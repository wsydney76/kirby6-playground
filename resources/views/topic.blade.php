@php
    /** @var \Kirby\Cms\Page $page */
    /** @var \Illuminate\Support\Collection<array-key, \Kirby\Cms\Page> $posts */
    /** @var \Kirby\Toolkit\Pagination|null $pagination */
    /** @var \Kirby\Cms\Page|null $latestPost */
@endphp

<x-layouts.app :page="$page"
       main-width="xl"
       :featured-image="$latestPost?->featuredImage()->toFile()"
       :title="'Topic: ' . $page->title()">
    <x-topic.hierarchy :topic="$page" />
    <x-page.blocks :page="$page" />
    <x-page.cards :items="$posts->all()" :pagination="$pagination" />
</x-layouts.app>
