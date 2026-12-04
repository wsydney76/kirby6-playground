@php
    /** @var \Kirby\Cms\Page $page */
    /** @var \Illuminate\Support\Collection<array-key, \Kirby\Cms\Page> $posts */
@endphp

<x-app :page="$page">
    <x-page-blocks :page="$page" />
    <x-pages-list :items="$posts->all()" heading="New Posts" />
</x-app>
