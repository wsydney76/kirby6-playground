import Amplitude from 'amplitudejs';

/*
 * Each player maps to a song index in one shared Amplitude instance.
 * Amplitude loads metadata for the active track, so a temporary audio element
 * reads each track's duration independently and releases its source afterward.
 * Switching tracks saves the outgoing position and restores the controls
 * after Amplitude resets them.
 * Play resumes there, while seeking on an idle slider starts at the chosen position.
 * Starting Amplitude playback also pauses any native audio players on the page.
 */
function formatTime(time, minuteDigits = 1) {
    const totalSeconds = Math.floor(time);
    const hours = Math.floor(totalSeconds / 3600);
    const minutes = Math.floor(totalSeconds / 60) % 60;
    const seconds = String(totalSeconds % 60).padStart(2, '0');
    const clock = `${String(minutes).padStart(hours > 0 ? 2 : minuteDigits, '0')}:${seconds}`;

    return hours > 0 ? `${hours}:${clock}` : clock;
}

function loadDuration(url, label) {
    const audio = new Audio();
    audio.preload = 'metadata';
    audio.addEventListener('loadedmetadata', () => {
        if (Number.isFinite(audio.duration) && audio.duration > 0) {
            label.textContent = formatTime(audio.duration);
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
    const positions = new Map();
    let pendingSeek = null;
    const renderPosition = (index, { seconds, percentage }) => {
        const player = players[index];
        player.querySelector('.amplitude-song-slider').value = percentage;
        if (seconds !== undefined) {
            player.querySelector('.amplitude-current-time').textContent = formatTime(seconds, 2);
        }
    };

    Amplitude.init({
        songs,
        continue_next: false,
        callbacks: {
            song_change: () => {
                pendingSeek = positions.get(Amplitude.getActiveIndex()) ?? null;
                positions.forEach((position, index) => renderPosition(index, position));
            },
        },
    });

    const amplitudeAudio = Amplitude.getAudio();
    const canSeek = () => amplitudeAudio.readyState >= HTMLMediaElement.HAVE_METADATA
        && Number.isFinite(amplitudeAudio.duration) && amplitudeAudio.duration > 0;
    const applyPendingSeek = () => {
        if (pendingSeek === null) return;

        const index = Amplitude.getActiveIndex();
        if (!canSeek()) {
            renderPosition(index, pendingSeek);
            return;
        }

        const duration = amplitudeAudio.duration;
        const seconds = pendingSeek.seconds ?? duration * (pendingSeek.percentage / 100);
        amplitudeAudio.currentTime = seconds;
        renderPosition(index, { seconds, percentage: seconds / duration * 100 });
        pendingSeek = null;
    };

    const rememberPositionBeforeSwitch = (nextIndex) => {
        const activeIndex = Amplitude.getActiveIndex();
        if (nextIndex === activeIndex) return;

        if (pendingSeek !== null) {
            positions.set(activeIndex, pendingSeek);
        } else if (canSeek() && !amplitudeAudio.ended && amplitudeAudio.currentTime < amplitudeAudio.duration) {
            const seconds = amplitudeAudio.currentTime;
            positions.set(activeIndex, { seconds, percentage: seconds / amplitudeAudio.duration * 100 });
        }
    };

    amplitudeAudio.addEventListener('ended', () => positions.delete(Amplitude.getActiveIndex()));
    amplitudeAudio.addEventListener('loadedmetadata', applyPendingSeek);
    amplitudeAudio.addEventListener('durationchange', applyPendingSeek);
    amplitudeAudio.addEventListener('timeupdate', applyPendingSeek);

    players.forEach((player, index) => {
        const playButton = player.querySelector('.amplitude-play-pause');
        const rememberPosition = () => rememberPositionBeforeSwitch(index);
        // Capture the position before Amplitude handles mouse, keyboard, or touch activation.
        playButton.addEventListener('click', rememberPosition, { capture: true });
        playButton.addEventListener('touchend', rememberPosition, { capture: true });

        const slider = player.querySelector('.amplitude-song-slider');
        const seekFromSlider = () => {
            const needsPlayback = index !== Amplitude.getActiveIndex() || amplitudeAudio.paused || amplitudeAudio.ended;
            if (!needsPlayback && canSeek()) return;

            const percentage = slider.valueAsNumber;
            if (needsPlayback) {
                rememberPositionBeforeSwitch(index);
                Amplitude.playSongAtIndex(index);
            }
            pendingSeek = { percentage };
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
