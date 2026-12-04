@php
    /** @var \Kirby\Cms\Page $page */
    /** @var \Kirby\Cms\Page|null $latestPost */
    /** @var \Illuminate\Support\Collection<array-key, \Kirby\Cms\Page> $posts */
    /** @var \Kirby\Toolkit\Pagination|null $pagination */
@endphp

<x-app :page="$page" main-width="xl" :featured-image="$latestPost?->featuredImage()->toFile()">
    <x-page-blocks :page="$page" />
    <x-pages-cards :items="$posts->all()" :pagination="$pagination" />
</x-app>
