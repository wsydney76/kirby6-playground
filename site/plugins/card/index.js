window.panel.plugin("wsydney76/card", {
  blocks: {
    card: {
      data() {
        return {
          linkedPage: null,
        };
      },

      computed: {
        cardType() {
          return this.content.cardtype;
        },
        pageReference() {
          return this.cardType === "page" ? this.content.page?.[0] : null;
        },
        image() {
          return this.cardType === "manual"
            ? this.content.image?.[0]
            : this.linkedPage?.content?.featuredimage?.[0];
        },
      },

      watch: {
        pageReference: {
          immediate: true,
          async handler(reference, previous, onCleanup) {
            this.linkedPage = null;
            const id = typeof reference === "string" ? reference : reference?.id;
            if (!id) return;

            let current = true;
            onCleanup(() => {
              current = false;
            });

            try {
              const page = await this.$api.pages.get(id);
              if (current) this.linkedPage = page;
            } catch {
              // A deleted or inaccessible page leaves the placeholder visible.
            }
          },
        },
      },

      template: `
        <div @dblclick="open">
          <k-image-frame
            class="k-block-type-card-image"
            :file="typeof image === 'string' ? image : undefined"
            :src="image?.url"
            :alt="image?.alt"
            cover
            ratio="16/9"></k-image-frame>

          <div v-if="cardType === 'manual'">
            <h2 class="k-block-type-card-heading">
              <k-writer-input
                :disabled="disabled"
                :inline="true"
                :marks="false"
                :value="content.heading"
                :placeholder="field('heading')?.placeholder"
                @input="update({ heading: $event })"></k-writer-input>
            </h2>

            <div class="k-block-type-card-text">
              <k-writer-input
                :disabled="disabled"
                :inline="true"
                :marks="false"
                :value="content.subheading"
                :placeholder="field('subheading')?.placeholder"
                @input="update({ subheading: $event })"></k-writer-input>
            </div>
          </div>

          <div v-if="cardType === 'page'">
            <h2 class="k-block-type-card-heading">{{ linkedPage?.title ?? field('heading')?.placeholder }}</h2>
            <div
              class="k-block-type-card-text"
              v-safe-html="linkedPage ? linkedPage.content?.subheading : field('subheading')?.placeholder"
            ></div>
          </div>
        </div>
      `,
    },
  },
});
