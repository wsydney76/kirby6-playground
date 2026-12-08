<template>
    <div>
        <k-block-figure
            @open="open"
            @update="update"
        >
            <div class="k-block-type-audio--wrapper" :style="wrapperStyle">
                <div class="k-block-type-audio--poster">
                    <k-image-frame
                        v-if="poster"
                        :file="poster"
                        fit="cover"
                    ></k-image-frame>
                </div>
                <div class="k-block-type-audio--panel" @dblclick.stop>
                    <k-text-input
                        :aria-label="field('title').label"
                        :placeholder="field('title').placeholder"
                        :value="content.title"
                        class="k-block-type-audio--title"
                        @input="update({ title: $event })"></k-text-input>

                    <k-text-input
                        :aria-label="field('artist').label"
                        :placeholder="field('artist').placeholder"
                        :value="content.artist"
                        class="k-block-type-audio--artist"
                        @input="update({ artist: $event })"></k-text-input>

                    <k-text-input
                        :aria-label="field('album').label"
                        :placeholder="field('album').placeholder"
                        :value="content.album ?? ''"
                        class="k-block-type-audio--album"
                        @input="update({ album: $event })"></k-text-input>

                    <k-textarea-input
                        :buttons="false"
                        :placeholder="field('description').placeholder"
                        :value="content.description"
                        class="k-block-type-audio--description"
                        @input="update({ description: $event })"></k-textarea-input>

                    <audio
                        v-if="audioFile"
                        :key="audioFile.url"
                        aria-label="Audio player"
                        class="k-block-type-audio--element"
                        controls
                    >
                        <source :src="audioFile.url" :type="audioFile.mime"/>
                    </audio>
                </div>
            </div>
        </k-block-figure>

        <details class="k-block-type-audio--fields" @dblclick.stop>
            <summary>Audio settings</summary>
            <div class="k-block-type-audio--field-controls">
                <k-filepicker-field
                    v-for="name in ['poster', 'source']"
                    :key="name"
                    v-bind="field(name)"
                    :name="name"
                    :value="content[name] ?? []"
                    @input="update({ [name]: $event })"></k-filepicker-field>

                <div>
                    <k-color-field
                        :value="content.backgroundcolor"
                        :label="field('backgroundcolor').label + ' (choose a dark color)'"
                        :placeholder="field('backgroundcolor').placeholder"
                        :options="field('backgroundcolor').options"
                        :alpha="false"
                        @input="update({ backgroundcolor: $event })"></k-color-field>
                    <p
                        class="k-block-type-audio--contrast-status"
                        :class="{ 'k-block-type-audio--contrast-status-valid': hasSufficientContrast }"
                        role="status"
                    >
                        <k-icon :type="hasSufficientContrast ? 'check' : 'alert'" aria-hidden="true"></k-icon>
                        {{ backgroundColorStatus }}
                    </p>
                </div>
            </div>
        </details>
    </div>
</template>

<script>
export default {
    data() {
        return {
            audioFile: null
        };
    },

    computed: {
        poster() {
            return this.content.poster?.[0] ?? null;
        },

        source() {
            return this.content.source?.[0] ?? null;
        },

        isBackgroundColorValid() {
            const color = this.content.backgroundcolor;
            return color == null || color === "" || /^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i.test(color);
        },

        backgroundColorStatus() {
            if (!this.isBackgroundColorValid) {
                return "Invalid hex color.";
            }

            return this.hasSufficientContrast ? "Sufficient contrast" : "Insufficient contrast";
        },

        hasSufficientContrast() {
            // implements the WCAG 2.1 / 2.2 Level AA contrast requirement,
            // which requires a minimum contrast ratio of 4.5:1 for normal-sized text.
            const color = this.content.backgroundcolor;
            if (color == null || color === "") {
                return true;
            }

            if (!this.isBackgroundColorValid) {
                return false;
            }

            const hex = color.slice(1);
            const channels = hex.length === 3
                ? [...hex].map(digit => digit.repeat(2))
                : hex.match(/../g);

            const [red, green, blue] = channels.map(channel => {
                const srgb = parseInt(channel, 16) / 255;
                return srgb <= 0.04045
                    ? srgb / 12.92
                    : ((srgb + 0.055) / 1.055) ** 2.4;
            });

            const luminance = 0.2126 * red + 0.7152 * green + 0.0722 * blue;
            const contrast = 1.05 / (luminance + 0.05);

            return contrast >= 4.5;
        },

        wrapperStyle() {
            const backgroundColor = this.content.backgroundcolor;
            return {
                backgroundColor: backgroundColor ? backgroundColor : null,
                "--audio-player-background": `color-mix(in srgb, ${backgroundColor || "#020617"} 25%, white)`
            };
        },
    },

    watch: {
        source: {
            immediate: true,

            async handler(source, _previous, onCleanup) {
                this.audioFile = null;

                if (!source?.startsWith("file://")) {
                    return;
                }

                let current = true;
                onCleanup(() => {
                    current = false;
                });

                try {
                    const uuid = source.slice("file://".length);
                    const file = await this.$api.get(`files/@${encodeURIComponent(uuid)}`);

                    if (current && file.url) {
                        this.audioFile = file;
                    }
                } catch {
                    // Keep the player hidden if the file is unavailable.
                }
            }
        }
    }
};
</script>

<style>
.k-block-type-audio--fields {
    margin-top: 16px;
}

.k-block-type-audio--fields > summary {
    cursor: pointer;
}

.k-block-type-audio--field-controls {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 12rem), 1fr));
    align-items: flex-start;
    gap: 30px;
    margin-top: 12px;
    border: 1px solid #999;
    border-radius: 6px;
    padding: 12px;
    background-color: #F3F7FC;

}

.k-block-type-audio--contrast-status {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 6px;
    color: #a31621;
    font-size: var(--text-sm);
}

.k-block-type-audio--contrast-status-valid {
    color: #166534;
}

.k-block-type-audio--wrapper {
    display: flex;
    background: #020617;
    color: white;
    border-radius: 6px;
    overflow: hidden;
}

.k-block-type-audio--poster {
    width: 12rem;
    margin-right: 1rem;
    background: #333;
    flex-shrink: 0;
}

.k-block-type-audio--panel {
  padding: 8px 0;
}

.k-block-type-audio--title,
.k-block-type-audio--artist {
    font-size: 1.5rem;
}

.k-block-type-audio--album {
    font-size: 18px;
}

.k-block-type-audio--poster figure {
    flex-shrink: 0;
    height: 100%;
    width: 100%;
}

.k-block-type-audio--poster figure img {
    object-fit: cover !important;
    object-position: center !important;
    height: 100%;
    width: 100%;
}

.k-block-type-audio--title {
    font-weight: 600;
}

.k-block-type-audio--artist,
.k-block-type-audio--album {
    opacity: 85%;
}

.k-block-type-audio--description {
    margin-top: 1rem;
    line-height: 1.5;
}

.k-block-type-audio--element {
    margin-top: 1rem;
    margin-bottom: 1rem;
    height: 2rem;
    border-radius: 9999px;
    background-color: var(--audio-player-background);
}

.k-block-type-audio--element::-webkit-media-controls-panel {
    background-color: var(--audio-player-background);
}

textarea {
    margin-left: 10px;
    padding-right: 20px;
}
</style>
