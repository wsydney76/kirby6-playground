import DoiField from "./components/fields/DoiField.vue";

window.panel.plugin("pluginauthor/doi", {
  fields: {
    doi: DoiField
  }
});
