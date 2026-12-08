<template>
    <k-block-figure @open="open">
        <k-audio-field
            ref="audio"
            v-bind="field('audio')"
            :disabled="disabled || field('audio').disabled"
            :label="null"
            :show-preview="true"
            :value="content.audio"
            @input="update({ audio: $event })"></k-audio-field>
    </k-block-figure>
</template>
<script>
export default {
    methods: {
        focus() {
            this.$refs.audio.focus();
        }
    }
};
</script>
