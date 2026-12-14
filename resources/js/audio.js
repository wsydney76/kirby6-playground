import Amplitude from 'amplitudejs';

/*
 * Each player maps to a song index in one shared Amplitude instance.
 * Amplitude loads metadata for the active track, so a temporary audio element
 * reads each track's duration independently and releases its source afterward.
 * Seeking on an idle slider starts its track. The chosen percentage is
 * applied as soon as the shared audio element knows that track’s duration.
 * Starting Amplitude playback also pauses any native audio players on the page.
 */
function loadDuration(url, label) {
    const audio = new Audio();
    audio.preload = 'metadata';
    audio.addEventListener('loadedmetadata', () => {
        if (Number.isFinite(audio.duration) && audio.duration > 0) {
            const totalSeconds = Math.floor(audio.duration);
            const hours = Math.floor(totalSeconds / 3600);
            const minutes = Math.floor(totalSeconds / 60) % 60;
            const seconds = String(totalSeconds % 60).padStart(2, '0');

            label.textContent = hours > 0
                ? `${hours}:${String(minutes).padStart(2, '0')}:${seconds}`
                : `${minutes}:${seconds}`;
        }

        audio.removeAttribute('src');
        audio.load();
    }, { once: true });
    audio.src = url;
}

const players = document.querySelectorAll('.amplitude');
const songs = Array.from(players, (player, index) => {
    player.querySelectorAll('.amplitude-play-pause, .amplitude-song-slider, .amplitude-current-time')
        .forEach((control) => control.dataset.amplitudeSongIndex = index);

    loadDuration(player.dataset.url, player.querySelector('[data-audio-duration]'));

    return {
        name: player.dataset.name,
        artist: player.dataset.artist,
        album: player.dataset.album,
        url: player.dataset.url,
    };
});

if (songs.length) {
    let pendingSeek = null;
    Amplitude.init({
        songs,
        continue_next: false,
        callbacks: {
            song_change: () => { pendingSeek = null; },
        },
    });

    const amplitudeAudio = Amplitude.getAudio();
    const canSeek = () => amplitudeAudio.readyState >= HTMLMediaElement.HAVE_METADATA
        && Number.isFinite(amplitudeAudio.duration) && amplitudeAudio.duration > 0;
    const applyPendingSeek = () => {
        if (pendingSeek !== null && canSeek()) {
            amplitudeAudio.currentTime = amplitudeAudio.duration * (pendingSeek / 100);
            pendingSeek = null;
        }
    };

    amplitudeAudio.addEventListener('loadedmetadata', applyPendingSeek);
    amplitudeAudio.addEventListener('durationchange', applyPendingSeek);

    players.forEach((player, index) => {
        const slider = player.querySelector('.amplitude-song-slider');
        const seekFromSlider = () => {
            const needsPlayback = index !== Amplitude.getActiveIndex() || amplitudeAudio.paused || amplitudeAudio.ended;
            if (!needsPlayback && canSeek()) return;

            const percentage = slider.valueAsNumber;
            if (needsPlayback) {
                Amplitude.playSongAtIndex(index);
                slider.value = percentage;
            }
            pendingSeek = percentage;
            applyPendingSeek();
        };

        slider.addEventListener('change', seekFromSlider);
        // A click on the current slider value can occur without a change event.
        slider.addEventListener('click', seekFromSlider);
    });

    amplitudeAudio.addEventListener('play', () => {
        document.querySelectorAll('audio').forEach((audio) => {
            if (audio !== amplitudeAudio) audio.pause();
        });
    });
}
