@php
    /** @var \Kirby\Cms\Page $page */
@endphp

<x-layouts.app
    :page="$page"
    :page-nav="true"
    :prev="$page->prevListed()"
    :next="$page->nextListed()"
>
    <x-post.meta :post="$page" />
    <x-page.blocks :page="$page" />
    <x-page.buttons :items="$page->topics()->toPages()->values()" prefix="Topic" />
</x-layouts.app>
