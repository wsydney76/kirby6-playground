import Audio from './components/Audio.vue';

// Accept HMR as per: https://vitejs.dev/guide/api-hmr.html
if (import.meta.hot) {
  import.meta.hot.accept(() => {
    console.log("HMR")
  });
}

panel.plugin("cookbook/audio-block", {
  blocks: {
    audio: Audio
  }
});
