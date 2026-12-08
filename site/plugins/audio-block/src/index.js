import Audio from './components/Audio.vue';
import AudioField from './components/AudioField.vue';

panel.plugin("cookbook/audio-block", {
  fields: {
    audio: AudioField
  },
  blocks: {
    audio: Audio
  }
});

document.addEventListener("play", (event) => {
  const player = event.target;

  if (!(player instanceof HTMLAudioElement)) {
    return;
  }

  document.querySelectorAll("audio").forEach((audio) => {
    if (audio !== player) {
      audio.pause();
    }
  });
}, true);
