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
