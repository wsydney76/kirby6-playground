import Alpine from 'alpinejs';

Alpine.data('audioPlayer', (song) => ({
    player: null,
    durationProbe: null,
    song,
    songIndex: null,
    seconds: 0,
    duration: 0,
    percentage: 0,
    pendingSeek: null,
    playing: false,
    volume: 100,
    volumeOpen: false,

    init() {
        this.player = this;
        this.$store.audioPlaylist.register(this.player);

        const durationProbe = new Audio();
        this.durationProbe = durationProbe;
        durationProbe.preload = 'metadata';
        durationProbe.onloadedmetadata = () => {
            const duration = durationProbe.duration;
            if (this.duration === 0 && Number.isFinite(duration) && duration > 0) {
                this.duration = duration;
                if (this.pendingSeek !== null) this.seconds = duration * (this.percentage / 100);
            }
            this.releaseProbe();
        };
        durationProbe.onerror = () => this.releaseProbe();
        durationProbe.src = this.song.url;
    },

    destroy() {
        this.releaseProbe();
        this.$store.audioPlaylist.unregister(this.player);
        this.player = null;
    },

    releaseProbe() {
        const { durationProbe } = this;
        if (!durationProbe) return;

        durationProbe.onloadedmetadata = null;
        durationProbe.onerror = null;
        durationProbe.removeAttribute('src');
        durationProbe.load();
        this.durationProbe = null;
    },

    formatTime(time, minuteDigits = 1) {
        const totalSeconds = Math.floor(time);
        const hours = Math.floor(totalSeconds / 3600);
        const minutes = Math.floor(totalSeconds / 60) % 60;
        const seconds = String(totalSeconds % 60).padStart(2, '0');
        const clock = `${String(minutes).padStart(hours > 0 ? 2 : minuteDigits, '0')}:${seconds}`;

        return hours > 0 ? `${hours}:${clock}` : clock;
    },

    get elapsedLabel() {
        return this.formatTime(this.seconds, 2);
    },
    get durationLabel() {
        return this.duration > 0 ? this.formatTime(this.duration) : '—';
    },
    get isCurrentTrack() {
        const playlist = this.$store.audioPlaylist;
        return playlist.hasStartedPlayback && playlist.isActive(this.player);
    },
    get playLabel() {
        return `${this.playing ? 'Pause' : 'Play'} ${this.song?.name ?? ''}`.trim();
    },

    scrollIntoView() {
        const { $el } = this;
        const { top, right, bottom, left } = $el.getBoundingClientRect();
        const { clientWidth, clientHeight } = document.documentElement;

        if (top < 0 || left < 0 || bottom > clientHeight || right > clientWidth) {
            $el.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
        }
    },

    playAdjacentTrack(offset) {
        this.$store.audioPlaylist.playAdjacentTrack(this.player, offset);
    },

    togglePlayback() {
        this.$store.audioPlaylist.togglePlayback(this.player);
    },
    scrub(percentage) {
        this.$store.audioPlaylist.scrub(this.player, percentage);
    },
    seek(percentage) {
        this.$store.audioPlaylist.seek(this.player, percentage);
    },
    setVolume(volume) {
        this.$store.audioPlaylist.setVolume(volume);
    },

    toggleMute() {
        this.$store.audioPlaylist.toggleMute(this.volume);
    },

    toggleVolume() {
        this.volumeOpen = !this.volumeOpen;
        if (this.volumeOpen) this.$nextTick(() => {
            if (this.volumeOpen) this.$refs.volumeSlider.focus();
        });
    },
    dismissVolume(event) {
        if (!this.volumeOpen) return;

        event.stopPropagation();
        this.volumeOpen = false;
        this.$refs.volumeButton.focus();
    },
}));
