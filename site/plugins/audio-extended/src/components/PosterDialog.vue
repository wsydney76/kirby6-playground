<template>
    <k-dialog
        :visible="visible"
        :cancel-button="false"
        :submit-button="$t('close')"
        @cancel="$emit('cancel')"
        @submit="$emit('submit')"
    >
        <component
            :is="PosterPicker"
            v-bind="field"
            name="poster"
            :value="getPoster()"
            :get-picker="getPicker"
            :set-poster="setPoster"
            @input="setPoster"></component>
    </k-dialog>
</template>

<script>
import { resolveComponent } from "vue";

export default {
    props: {
        field: Object,
        getPicker: Function,
        getPoster: Function,
        setPoster: Function,
        visible: Boolean
    },
    emits: ["cancel", "submit"],
    setup() {
        const PosterPicker = {
            extends: resolveComponent("k-filepicker-field"),
            props: {
                getPicker: Function,
                setPoster: Function
            },
            computed: {
                uploadOptions() {
                    const { uploadOptions, $panel } = this.getPicker();
                    const setPoster = this.setPoster;

                    // The picker in this dialog unmounts while Kirby's uploader is open.
                    // Save through the audio field when the upload finishes.
                    return {
                        ...uploadOptions,
                        on: {
                            async done(files) {
                                if (files.length > 0) {
                                    setPoster(files.map(file => file.uuid ?? file.id));
                                    await $panel.content.update();
                                }
                            }
                        }
                    };
                }
            },
            methods: {
                open() {
                    // The picker in Audio settings stays mounted and receives the selection.
                    this.getPicker().open();
                }
            }
        };

        return { PosterPicker };
    }
};
</script>
