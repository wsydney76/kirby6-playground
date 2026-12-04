@props(['page'])

<x-app :page="$page" main-width="xl">
    <x-layouts :layouts="$page->layout()->toLayouts()" />
    <x-addresses :addresses="$page->addresses()->toStructure()->values()" />
</x-app>
