<x-app :page="$page"
       main-width="xl"
       :featured-image="$latestPost?->featuredImage()->toFile()"
       :title="t('Topic', 'Topic') . ': ' . $page->title()">
    <x-topic-hierarchy :topic="$page" />
    <x-page-blocks :page="$page" />
    <x-pages-cards :items="$posts->all()" :pagination="$pagination" />
</x-app>
