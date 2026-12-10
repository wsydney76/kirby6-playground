<template>
    <div>
        <k-block-figure
            :disabled="disabled"
            :is-empty="!image"
            :empty-text="$t('field.blocks.image.placeholder')"
            empty-icon="image"
            @open="showSettings"
        >
            <span class="fullwidthimage-preview">
                <k-image-frame :file="image" cover :ratio="`100/${heightPercent}`"></k-image-frame>

                <component
                    :is="captionTag"
                    class="fullwidthimage-caption"
                    :class="{ 'fullwidthimage-caption-darkened': darken && content.caption }"
                >
                    <input
                        v-model="caption"
                        type="text"
                        class="fullwidthimage-caption-input"
                        :aria-label="field('caption').label"
                        :placeholder="disabled ? '' : field('caption').placeholder"
                        :disabled="disabled"
                        @dblclick.stop
                        @keydown.stop
                    />
                </component>

                <span v-if="copyright" class="fullwidthimage-credit">Photo: {{ copyright }}</span>
            </span>
        </k-block-figure>

        <details ref="settings" class="fullwidthimage-settings" @dblclick.stop>
            <summary>{{ $t('settings') }}</summary>
            <k-fieldset
                class="fullwidthimage-settings-fields"
                :disabled="disabled"
                :fields="settingsFields"
                :value="{ ...content, darken, heightpercent: heightPercent }"
                @input="update"
            ></k-fieldset>
        </details>
    </div>
</template>

<script>
export default {
    data() {
        return {
            copyright: ""
        };
    },

    computed: {
        image() {
            return this.content.image?.[0];
        },

        caption: {
            get() {
                return this.content.caption ?? "";
            },

            set(caption) {
                this.update({ caption });
            }
        },

        captionTag() {
            const tag = this.content.tag;
            return ["h1", "h2", "h3", "h4", "h5", "h6", "p"].includes(tag) ? tag : "div";
        },

        settingsFields() {
            return {
                image: { ...this.field("image"), width: "1/2", layout: "list" },
                heightpercent: { ...this.field("heightpercent"), width: "1/2" },
                darken: { ...this.field("darken"), width: "1/2" },
                tag: { ...this.field("tag"), width: "1/2" }
            };
        },

        heightPercent() {
            const { min, max, default: defaultHeight } = this.field("heightpercent");
            const height = Number(this.content.heightpercent || defaultHeight);
            return Number.isFinite(height) ? Math.min(max, Math.max(min, height)) : defaultHeight;
        },

        darken() {
            return [true, "true", 1, "1", "on"].includes(this.content.darken);
        }
    },

    methods: {
        showSettings() {
            if (this.disabled) return;

            const settings = this.$refs.settings;
            settings.open = true;
            settings.firstElementChild.focus();
        }
    },

    watch: {
        image: {
            immediate: true,
            async handler(image, _previous, onCleanup) {
                this.copyright = "";
                if (!image) return;

                let current = true;
                onCleanup(() => {
                    current = false;
                });

                let endpoint;
                if (image.startsWith("file://")) {
                    endpoint = `files/@${encodeURIComponent(image.slice("file://".length))}`;
                } else {
                    const parts = image.split("/");
                    const filename = encodeURIComponent(parts.pop());
                    const parent = parts.length ? `pages/${parts.map(encodeURIComponent).join("+")}/` : "";
                    endpoint = `${parent}files/${filename}`;
                }

                try {
                    const file = await this.$api.get(`${endpoint}?select=content`);
                    if (current) this.copyright = file.content?.copyright?.trim() ?? "";
                } catch {
                    // The image preview can still render when its metadata is unavailable.
                }
            }
        }
    }
};
</script>

<style>
.k-block-type-fullwidthimage .fullwidthimage-preview {
    position: relative;
    display: block;
    overflow: hidden;
}

.k-block-type-fullwidthimage .fullwidthimage-caption {
    position: absolute;
    inset: 0;
    display: grid;
    align-items: center;
    padding-inline: 1rem;
    pointer-events: none;
}

.k-block-type-fullwidthimage .fullwidthimage-caption-darkened {
    background: rgb(0 0 0 / 30%);
}

.k-block-type-fullwidthimage .fullwidthimage-caption-input {
    width: 100%;
    min-width: 0;
    padding: 0.2em;
    border: 0;
    background: transparent;
    color: white;
    font: inherit;
    font-size: clamp(1rem, 3vw, 2.25rem);
    font-weight: 600;
    letter-spacing: 0.025em;
    text-align: center;
    text-shadow: 0 1px 4px black;
    pointer-events: auto;
}

.k-block-type-fullwidthimage .fullwidthimage-caption-input::placeholder {
    color: white;
    opacity: 0.85;
}

.k-block-type-fullwidthimage .fullwidthimage-credit {
    position: absolute;
    right: 0;
    bottom: 0;
    max-width: 100%;
    padding: 0.25rem 0.5rem;
    background: rgb(0 0 0 / 50%);
    color: white;
    font-size: 0.875rem;
    overflow-wrap: anywhere;
    pointer-events: none;
}

.k-block-type-fullwidthimage .fullwidthimage-settings {
    margin-top: 0.75rem;
}

.k-block-type-fullwidthimage .fullwidthimage-settings > summary {
    cursor: pointer;
}

.k-block-type-fullwidthimage .fullwidthimage-settings-fields {
    margin-top: 0.75rem;
    padding: 0.75rem;
    border: 1px solid var(--color-border);
    border-radius: var(--rounded);
}
</style>
