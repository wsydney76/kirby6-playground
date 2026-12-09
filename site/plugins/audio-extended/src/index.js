import Audio from './components/Audio.vue';
import AudioField from './components/AudioField.vue';
import PosterDialog from './components/PosterDialog.vue';

panel.plugin("wsydney76/audio-extended", {
  components: {
    "k-audio-poster-dialog": PosterDialog
  },
  fields: {
    audio: AudioField
  },
  blocks: {
    audioextended: Audio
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
