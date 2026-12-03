<template>
    <k-field
        class="k-doi-field"
        :disabled="disabled"
        :help="help"
        :label="label"
        :required="required"
    >
        <k-input
            :after="after"
            :before="before"
            :disabled="disabled"
            :required="required"
            type="text"
            :value="value"
            @input="onInput"
        >
            <template #icon>
                <k-button
                    v-if="link"
                    :icon="icon"
                    :link="'https://doi.org/' + value"
                    :title="$t('open')"
                    class="k-input-icon-button"
                    tabindex="-1"
                    target="_blank"
                />
            </template>
        </k-input>
    </k-field>
</template>

<script>
export default {
    inheritAttrs: false,
    props: {
        after: String,
        before: String,
        disabled: Boolean,
        help: String,
        icon: String,
        label: String,
        link: Boolean,
        required: Boolean,
        value: String
    },
    emits: ["input"],
    methods: {
        onInput(value) {
            this.$emit("input", value);
        }
    }
};
</script>

<style>
/* optional styles for the component */
</style>