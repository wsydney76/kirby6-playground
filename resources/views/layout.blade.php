@php
    /** @var \Kirby\Cms\Page $page */
@endphp

<x-layouts.app :page="$page" main-width="xl">
    <x-layouts :layouts="$page->layout()->toLayouts()" />
    <x-addresses :addresses="$page->addresses()->toStructure()->values()" />
</x-layouts.app>
