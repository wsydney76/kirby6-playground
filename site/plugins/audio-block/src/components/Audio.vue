<template>
    <k-block-figure @open="open">
        <k-audio-field
            v-bind="field('audio')"
            :disabled="disabled || field('audio').disabled"
            :label="null"
            :value="content.audio"
            @input="update({ audio: $event })"></k-audio-field>
    </k-block-figure>
</template>
<script></script>