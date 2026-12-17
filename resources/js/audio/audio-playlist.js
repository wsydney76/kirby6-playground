import Alpine from 'alpinejs';
import Amplitude from 'amplitudejs';

const volumeStorageKey = 'audioPlaylist.volume';

/*
 * Alpine keeps the slider and elapsed time for each track. All players share
 * one Amplitude audio element, so switching tracks saves the outgoing position
 * before replacing the source. Idle slider changes override the saved position.
 * Each track loads its duration separately so it can be shown before playback.
 */
Alpine.store('audioPlaylist', {
    players: new Set(),
    audio: null,
    activePlayer: null,
    hasStartedPlayback: false,
    volume: 100,
    lastAudibleVolume: 100,

    init() {
        try {
            const saved = JSON.parse(localStorage.getItem(volumeStorageKey));
            if (Number.isInteger(saved?.volume) && saved.volume >= 0 && saved.volume <= 100) {
                this.volume = saved.volume;
            }
            if (this.volume > 0) {
                this.lastAudibleVolume = this.volume;
            } else if (
                Number.isInteger(saved?.lastAudibleVolume) &&
                saved.lastAudibleVolume > 0 &&
                saved.lastAudibleVolume <= 100
            ) {
                this.lastAudibleVolume = saved.lastAudibleVolume;
            }
        } catch {
            // Keep the default volume if storage is unavailable or invalid.
        }
    },

    register(player) {
        player.volume = this.volume;
        this.players.add(player);
        if (this.audio) {
            player.songIndex = Amplitude.addSong(player.song);
        } else if (this.players.size === 1) {
            queueMicrotask(() => this.initPlayback());
        }
    },

    unregister(player) {
        this.players.delete(player);
        if (this.isActive(player)) {
            Amplitude.pause();
            this.activePlayer = null;
        }
    },

    initPlayback() {
        if (this.audio || this.players.size === 0) return;

        const songs = Array.from(this.players, (player, index) => {
            player.songIndex = index;
            return player.song;
        });
        Amplitude.init({ songs, continue_next: false, volume: this.volume });
        this.audio = Amplitude.getAudio();
        this.activePlayer = this.players.values().next().value;

        const syncPosition = () => this.syncPosition();
        this.audio.addEventListener('loadedmetadata', syncPosition);
        this.audio.addEventListener('durationchange', syncPosition);
        this.audio.addEventListener('timeupdate', syncPosition);
        this.audio.addEventListener('volumechange', () => this.syncVolume());
        this.audio.addEventListener('pause', () => this.syncPlayback());
        this.audio.addEventListener('play', () => {
            this.hasStartedPlayback = true;
            this.syncPlayback();
            document.querySelectorAll('audio').forEach((element) => {
                if (element !== this.audio) element.pause();
            });
        });
        this.audio.addEventListener('ended', (event) => this.advanceTrack(event), { capture: true });
        this.syncVolume();
    },

    isActive(player) {
        return Alpine.raw(this.activePlayer) === Alpine.raw(player);
    },

    canSeek() {
        return (
            this.audio?.readyState >= HTMLMediaElement.HAVE_METADATA &&
            Number.isFinite(this.audio.duration) &&
            this.audio.duration > 0
        );
    },

    syncPosition() {
        if (!this.activePlayer || !this.canSeek()) return;

        const { audio, activePlayer } = this;
        const duration = audio.duration;
        if (activePlayer.pendingSeek !== null) {
            const { seconds, percentage } = activePlayer.pendingSeek;
            audio.currentTime = Math.min(seconds ?? duration * (percentage / 100), duration);
            activePlayer.pendingSeek = null;
        }

        activePlayer.duration = duration;
        activePlayer.seconds = audio.currentTime;
        activePlayer.percentage = (audio.currentTime / duration) * 100;
    },

    syncPlayback() {
        if (this.activePlayer) this.activePlayer.playing = !this.audio.paused && !this.audio.ended;
    },

    syncVolume() {
        const volume = this.audio.muted ? 0 : Math.round(this.audio.volume * 100);
        if (volume === this.volume) return;

        this.volume = volume;
        if (volume > 0) this.lastAudibleVolume = volume;
        this.players.forEach((player) => {
            player.volume = volume;
        });

        try {
            localStorage.setItem(
                volumeStorageKey,
                JSON.stringify({ volume, lastAudibleVolume: this.lastAudibleVolume })
            );
        } catch {
            // Volume changes still apply when storage is unavailable.
        }
    },

    advanceTrack(event) {
        const { activePlayer } = this;
        if (!activePlayer) return;

        activePlayer.pendingSeek = null;
        activePlayer.seconds = 0;
        activePlayer.percentage = 0;
        this.syncPlayback();

        // Amplitude's ended listener would schedule a stop on the shared audio element.
        event.stopImmediatePropagation();
        this.playAdjacentTrack(activePlayer, 1);
    },

    playAdjacentTrack(player, offset) {
        if (!this.audio) return;

        const players = Array.from(this.players);
        const index = players.findIndex((entry) => entry.songIndex === player.songIndex);
        if (index === -1) return;

        const target = players[(index + offset + players.length) % players.length];
        this.startTrack(target, 0);
        target.scrollIntoView();
    },

    startTrack(player, percentage) {
        const switchingTracks = !this.isActive(player);
        if (switchingTracks && this.activePlayer) {
            if (!this.audio.ended) this.syncPosition();
            this.activePlayer.playing = false;
        }

        if (percentage !== undefined) {
            player.percentage = percentage;
            if (player.duration > 0) player.seconds = player.duration * (percentage / 100);
            player.pendingSeek = { percentage };
        } else {
            player.pendingSeek ??= { seconds: player.seconds };
        }

        this.activePlayer = player;
        if (switchingTracks) {
            Amplitude.playSongAtIndex(player.songIndex);
        } else if (this.audio.paused || this.audio.ended) {
            Amplitude.play();
        }

        this.syncPosition();
        this.syncPlayback();
    },

    togglePlayback(player) {
        if (!this.audio) return;

        if (this.isActive(player) && player.playing) {
            Amplitude.pause();
            this.syncPlayback();
        } else {
            this.startTrack(player);
        }
    },

    scrub(player, percentage) {
        if (this.isActive(player) && player.playing && this.canSeek()) {
            player.pendingSeek = null;
            this.audio.currentTime = this.audio.duration * (percentage / 100);
            this.syncPosition();
        }
    },

    seek(player, percentage) {
        if (this.audio && (!this.isActive(player) || !player.playing || !this.canSeek())) {
            this.startTrack(player, percentage);
        }
    },

    toggleMute(volume) {
        this.setVolume(volume > 0 ? 0 : this.lastAudibleVolume);
    },

    setVolume(volume) {
        if (!this.audio) return;

        Amplitude.setVolume(volume);
        this.syncVolume();
    },
});
