panel.plugin('wsydney76/cta', {
  blocks: {
    cta: {
      data() {
        return { target: null };
      },

      template: `
        <div>

          <k-writer-input
            ref="heading"
            :nodes="false"
            :marks="field('heading').marks"
            :inline="field('heading').inline"
            :placeholder="field('heading').placeholder"
            :value="content.heading"
            class="heading"
            @input="update({ heading: $event })"></k-writer-input>


          <k-block-figure
            :empty-text="field('image').empty"
            :is-empty="!image"
            empty-icon="image"
            @open="open"
            @update="update"
          >
            <template v-if="image">
              <k-image-frame
                ratio="21/9"
                cover
                :file="typeof image === 'string' ? image : undefined"
                :src="image?.url"
                :alt="image?.alt"
              >
              </k-image-frame>
            </template>

          </k-block-figure>


          <div class="body">
            <k-writer-input
              :nodes="false"
              :marks="field('body').marks"
              :inline="field('body').inline"
              :placeholder="field('body').placeholder"
              :value="content.body"
              @input="update({ body: $event })"></k-writer-input>
          </div>


          <div v-if="target?.url">
            <div class="button">
              <k-writer-input
                :nodes="false"
                :marks="field('caption').marks"
                :inline="field('caption').inline"
                :placeholder="field('caption').placeholder"
                :value="content.caption"
                @input="update({ caption: $event })"></k-writer-input>
            </div>
            <div class="info" @click="open">
              Target: {{ target.title ?? target.text }}
            </div>
          </div>
          <div v-else
               class="box"
               @click="open"
               @keyup.enter="open"
               @keydown.space="open"
               tabindex="0">
            <!-- TODO: check for existing component (k-empty has different layout) -->
            <k-icon type="page"></k-icon>
            {{ field('target').empty }}
          </div>

        </div>
      `,

      computed: {
        image() {
          return this.content.image?.[0];
        },
        targetReference() {
          return this.content.target?.[0];
        },
      },
      watch: {
        targetReference: {
          immediate: true,
          async handler(reference, previous, onCleanup) {
            this.target = reference?.url ? reference : null;
            if (this.target) return;

            const id = typeof reference === 'string' ? reference : reference?.uuid ?? reference?.id;
            if (!id) return;

            let current = true;
            onCleanup(() => {
              current = false;
            });

            try {
              const page = await this.$api.pages.get(id);
              if (current) this.target = page;
            } catch {
              // Keep the placeholder visible when the page cannot be loaded.
            }
          },
        },
      },
      methods: {
        focus() {
          this.$refs.heading.focus();
        },
      },
    }
  },
});
