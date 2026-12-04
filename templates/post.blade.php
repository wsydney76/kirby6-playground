@php
    /** @var \Kirby\Cms\Page $page */
@endphp

<x-app :page="$page" :page-nav="true" :prev="$page->prevListed()" :next="$page->nextListed()">
    <x-post-meta :post="$page" />
    <x-page-blocks :page="$page" />
    <x-pages-buttons :items="$page->topics()->toPages()->values()" prefix="Topic" />
</x-app>
