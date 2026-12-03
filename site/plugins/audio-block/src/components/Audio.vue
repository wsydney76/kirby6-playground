<template>
    <k-block-figure
        :is-empty="!source"
        empty-icon="audio-file"
        empty-text="No file selected yet …"
        @open="open"
        @update="update"
    >
        <div class="k-block-type-audio-wrapper">
            <div class="k-block-type-audio-poster">
                <k-image-frame
                    v-if="poster"
                    :file="poster"
                    fit="cover"
                />
            </div>
            <div @dblclick.stop>
                <k-writer-input
                    :inline="true"
                    :marks="false"
                    :placeholder="field('title').placeholder"
                    :value="content.title"
                    class="k-block-type-audio-title"
                    @input="update({ title: $event })"
                />
                <k-writer-input
                    :inline="true"
                    :marks="false"
                    :placeholder="field('subtitle').placeholder"
                    :value="content.subtitle"
                    class="k-block-type-audio-subtitle"
                    @input="update({ subtitle: $event })"
                />
                <k-writer-input
                    :inline="true"
                    :marks="false"
                    :placeholder="field('description').placeholder"
                    :value="content.description"
                    class="k-block-type-audio-description"
                    @input="update({ description: $event })"
                />

                <audio class="k-block-type-audio-element" controls>
                    <source :src="source">
                </audio>
            </div>
        </div>
    </k-block-figure>
</template>

<script>
export default {
    data() {
        return {
            mime: 'audio/mpeg'
        };
    },
    computed: {
        poster() {
            return this.content.poster[0] || {};
        },
        source() {
            return this.content.source[0] || {};
        },
        raw() {
            return this.content;
        }
    },
    /*watch: {
        "source.link": {
            handler (link) {
                if (link) {
                    this.$api.get(link).then(file => {
                        this.mime = file.mime;
                    });
                }
            },
            immediate: true
        }
    }*/
};
</script>

<style lang="scss">
.k-block-type-audio-wrapper {
    display: flex;
    background: #020617;
    color: white;
}

.k-block-type-audio-poster {
    width: 12rem;
    margin-right: 1rem;
    background: #333;
    flex-shrink: 0;
}

.k-block-type-audio-title,
.k-block-type-audio-subtitle {
    font-size: 1.5rem;
}

.k-block-type-audio-poster figure {
    flex-shrink: 0;
    height: 100%;
    width: 100%;
}

.k-block-type-audio-poster figure img {
    object-fit: cover !important;
    object-position: center !important;
    height: 100%;
    width: 100%;
}

.k-block-type-audio-title {
    font-weight: 600;
}

.k-block-type-audio-subtitle {
    margin-bottom: 1rem;
    color: #D5E1FF;
}

.k-block-type-audio-description {
    line-height: 1.5;
}

.k-block-type-audio-element {
    margin-top: 2rem;
    margin-bottom: 1rem;
    height: 2rem;
}
</style>