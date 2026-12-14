<template>
    <k-field
        :label="label"
        :help="help"
        :required="required"
        :disabled="disabled"
        class="k-audio-field"
    >
        <k-fieldset
            v-if="!showPreview"
            :disabled="disabled"
            :fields="subfields"
            :value="{ ...content }"
            @input="update"
        ></k-fieldset>
        <template v-else>
            <div class="k-audio-field--wrapper" :style="wrapperStyle">
                <!-- Keep the same hit area even when no poster has been selected. -->
                <div
                    class="k-audio-field--poster"
                    :class="{ 'k-audio-field--poster-editable': canEditPoster }"
                    :role="canEditPoster ? 'button' : undefined"
                    :tabindex="canEditPoster ? 0 : undefined"
                    :aria-label="canEditPoster ? 'Choose or upload a poster' : undefined"
                    @dblclick.stop="openPosterDialog"
                    @keydown.enter.self.stop.prevent="openPosterDialog"
                    @keydown.space.self.stop.prevent="openPosterDialog"
                >
                    <k-image-frame v-if="poster" v-bind="poster" :cover="true"></k-image-frame>
                </div>
                <div
                    class="k-audio-field--panel"
                    :class="{ 'k-audio-field--panel-editable': !disabled }"
                    @dblclick.stop
                >
                    <k-text-input
                        ref="title"
                        :aria-label="field('title').label"
                        :placeholder="field('title').placeholder"
                        :disabled="disabled"
                        :value="content.title"
                        class="k-audio-field--title"
                        @input="update({ title: $event })"
                    ></k-text-input>

                    <k-text-input
                        :aria-label="field('artist').label"
                        :placeholder="field('artist').placeholder"
                        :disabled="disabled"
                        :value="content.artist"
                        class="k-audio-field--artist"
                        @input="update({ artist: $event })"
                    ></k-text-input>

                    <k-text-input
                        :aria-label="field('album').label"
                        :placeholder="field('album').placeholder"
                        :disabled="disabled"
                        :value="content.album ?? ''"
                        class="k-audio-field--album"
                        @input="update({ album: $event })"
                    ></k-text-input>

                    <k-textarea-input
                        :buttons="false"
                        :placeholder="field('description').placeholder"
                        :disabled="disabled"
                        :value="content.description"
                        class="k-audio-field--description"
                        @input="update({ description: $event })"
                    ></k-textarea-input>

                    <audio
                        v-if="audioFile"
                        :key="audioFile.url"
                        aria-label="Audio player"
                        class="k-audio-field--element"
                        controls
                    >
                        <source :src="audioFile.url" :type="audioFile.mime" />
                    </audio>
                </div>
                <button
                    v-if="!disabled"
                    type="button"
                    class="k-audio-field--edit"
                    aria-label="Audio settings"
                    :aria-expanded="settingsOpen"
                    title="Audio settings"
                    @click.stop="settingsOpen = !settingsOpen"
                    @dblclick.stop
                    @keydown.stop
                >
                    <k-icon type="edit"></k-icon>
                </button>
            </div>

            <div v-show="settingsOpen && !disabled" class="k-audio-field--fields" @dblclick.stop>
                <div ref="settingsFields" class="k-audio-field--field-controls">
                    <k-filepicker-field
                        ref="posterPicker"
                        v-bind="field('poster')"
                        name="poster"
                        :disabled="!canEditPoster"
                        :value="content.poster ?? []"
                        @input="update({ poster: $event })"
                    ></k-filepicker-field>

                    <k-filepicker-field
                        v-bind="field('source')"
                        name="source"
                        :disabled="disabled || field('source').disabled"
                        :value="content.source ?? []"
                        @input="update({ source: $event })"
                    ></k-filepicker-field>

                    <div>
                        <k-color-field
                            :disabled="disabled"
                            :value="content.backgroundcolor"
                            :label="field('backgroundcolor').label + ' (choose a dark color)'"
                            :placeholder="field('backgroundcolor').placeholder"
                            :options="field('backgroundcolor').options"
                            :alpha="false"
                            @input="update({ backgroundcolor: $event })"
                        ></k-color-field>
                        <p
                            class="k-audio-field--contrast-status"
                            :class="{ 'k-audio-field--contrast-status-valid': contrastLevel }"
                            role="status"
                        >
                            <k-icon
                                :type="contrastLevel ? 'check' : 'alert'"
                                aria-hidden="true"
                            ></k-icon>
                            {{ backgroundColorStatus }}
                        </p>
                    </div>
                </div>
            </div>
        </template>
    </k-field>
</template>

<script>
const DEFAULT_BACKGROUND_COLOR = '#020617';

export default {
    props: {
        contrastThresholdAA: { type: Number, default: 6 },
        contrastThresholdAAA: { type: Number, default: 10 },
        disabled: Boolean,
        endpoints: Object,
        fields: Object,
        help: String,
        label: String,
        required: Boolean,
        showPreview: { type: Boolean, default: true },
        value: [Array, Object],
    },

    emits: ['input'],

    data() {
        return {
            audioFile: null,
            poster: null,
            settingsOpen: false,
        };
    },

    computed: {
        content() {
            return this.value && !Array.isArray(this.value) ? this.value : {};
        },

        subfields() {
            return this.$helper.field.subfields(this, this.fields);
        },

        posterId() {
            return this.showPreview ? this.content.poster?.[0] : undefined;
        },

        canEditPoster() {
            return !this.disabled && !this.field('poster').disabled;
        },

        sourceId() {
            return this.showPreview ? this.content.source?.[0] : undefined;
        },

        isBackgroundColorValid() {
            const color = this.content.backgroundcolor;
            return color == null || color === '' || /^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i.test(color);
        },

        backgroundColorStatus() {
            if (!this.isBackgroundColorValid) {
                return 'Invalid hex color.';
            }

            const status = this.contrastLevel
                ? `Sufficient for ${this.contrastLevel}`
                : 'Insufficient contrast';
            return `${status} (${this.backgroundContrastRatio.toFixed(2)}:1)`;
        },

        contrastLevel() {
            const ratio = this.backgroundContrastRatio;
            if (ratio === null) {
                return null;
            }

            // Use the unrounded ratio and check AAA first so the status shows the highest level met.
            if (ratio >= this.contrastThresholdAAA) {
                return 'AAA';
            }

            return ratio >= this.contrastThresholdAA ? 'AA' : null;
        },

        backgroundColor() {
            return (
                (this.isBackgroundColorValid && this.content.backgroundcolor) ||
                DEFAULT_BACKGROUND_COLOR
            );
        },

        backgroundContrastRatio() {
            if (!this.isBackgroundColorValid) {
                return null;
            }

            const hex = this.backgroundColor.slice(1);
            const channels =
                hex.length === 3 ? [...hex].map((digit) => digit.repeat(2)) : hex.match(/../g);

            const [red, green, blue] = channels.map((channel) => {
                const srgb = parseInt(channel, 16) / 255;
                return srgb <= 0.04045 ? srgb / 12.92 : ((srgb + 0.055) / 1.055) ** 2.4;
            });

            const luminance = 0.2126 * red + 0.7152 * green + 0.0722 * blue;
            return 1.05 / (luminance + 0.05);
        },

        wrapperStyle() {
            return {
                backgroundColor: this.backgroundColor,
                '--audio-player-background': `color-mix(in srgb, ${this.backgroundColor} 25%, white)`,
            };
        },
    },

    watch: {
        settingsOpen: {
            flush: 'post',
            handler(open) {
                const fields = this.$refs.settingsFields;
                if (open && !this.disabled && fields) {
                    Array.from(fields.children).some((field) => this.$helper.focus(field));
                }
            },
        },

        posterId: {
            immediate: true,
            async handler(id, _previous, onCleanup) {
                this.poster = null;
                const item = await this.loadItem('poster', id, onCleanup);
                if (item?.url) {
                    this.poster = { ...item.image, src: item.url, srcset: undefined };
                }
            },
        },

        sourceId: {
            immediate: true,
            async handler(id, _previous, onCleanup) {
                this.audioFile = null;
                const item = await this.loadItem('source', id, onCleanup);
                if (item?.url) {
                    this.audioFile = item;
                }
            },
        },
    },

    methods: {
        focus() {
            this.$refs.title.$el.focus();
        },

        field(name) {
            return this.subfields[name];
        },

        openPosterDialog() {
            if (!this.canEditPoster) {
                return;
            }

            // Read the live value when returning from Kirby's selection or upload dialog.
            this.$panel.dialog.open({
                component: 'k-audio-poster-dialog',
                props: {
                    field: this.field('poster'),
                    getPoster: () => this.content.poster ?? [],
                    getPicker: () => this.$refs.posterPicker,
                    setPoster: (poster) => this.update({ poster }),
                },
                on: {
                    submit: () => this.$panel.dialog.close(),
                },
            });
        },

        update(values) {
            this.$emit('input', { ...this.content, ...values });
        },

        async loadItem(name, id, onCleanup) {
            if (!id) {
                return;
            }

            let current = true;
            onCleanup(() => {
                current = false;
            });

            try {
                const endpoint = this.field(name).endpoints.field;
                const [item] = await this.$panel.api.get(endpoint + '/items', { items: [id] });
                return current ? item : null;
            } catch {
                // Keep the preview hidden if the file is unavailable.
            }
        },
    },
};
</script>

<style>
.k-audio-field--fields {
    margin-top: 16px;
}

.k-audio-field--field-controls {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 12rem), 1fr));
    align-items: flex-start;
    gap: 30px;
    margin-top: 12px;
    border: 1px solid #999;
    border-radius: 6px;
    padding: 12px;
    background-color: #f3f7fc;
}

.k-audio-field--contrast-status {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 6px;
    color: #a31621;
    font-size: var(--text-sm);
}

.k-audio-field--contrast-status-valid {
    color: #166534;
}

.k-audio-field--wrapper {
    position: relative;
    display: flex;
    color: white;
    border-radius: 6px;
    overflow: hidden;
}

.k-audio-field--edit {
    position: absolute;
    inset-block-start: 0.5rem;
    inset-inline-end: 0.5rem;
    display: grid;
    place-items: center;
    width: 2rem;
    height: 2rem;
    border-radius: var(--rounded);
    background: var(--color-gray-900);
    color: white;
    cursor: pointer;
}

.k-audio-field--edit:focus-visible {
    outline: 2px solid white;
    outline-offset: -3px;
}

.k-audio-field--panel-editable {
    padding-inline-end: 3rem;
}

.k-audio-field--poster {
    width: 12rem;
    margin-right: 1rem;
    background: #333;
    flex-shrink: 0;
}

.k-audio-field--poster-editable {
    cursor: pointer;
}

.k-audio-field--poster-editable:focus-visible {
    outline: 2px solid white;
    outline-offset: -3px;
}

.k-audio-field--panel {
    padding: 8px 0;
}

.k-audio-field--title,
.k-audio-field--artist {
    font-size: 1.5rem;
}

.k-audio-field--album {
    font-size: 18px;
}

.k-audio-field--poster figure {
    flex-shrink: 0;
    height: 100%;
    width: 100%;
}

.k-audio-field--poster figure img {
    object-fit: cover !important;
    object-position: center !important;
    height: 100%;
    width: 100%;
}

.k-audio-field--title {
    font-weight: 600;
}

.k-audio-field--artist,
.k-audio-field--album {
    opacity: 85%;
}

.k-audio-field--description {
    margin-top: 1rem;
    line-height: 1.5;
}

.k-audio-field--element {
    margin-top: 1rem;
    margin-bottom: 1rem;
    height: 2rem;
    border-radius: 9999px;
    background-color: var(--audio-player-background);
}

.k-audio-field--element::-webkit-media-controls-panel {
    background-color: var(--audio-player-background);
}

.k-audio-field .k-audio-field--description textarea {
    margin-left: 10px;
    padding-right: 20px;
}
</style>
