@php
    /** @var \Kirby\Cms\Page $page */
@endphp

<x-layouts.app :page="$page">
    <x-kitchensink.notice />
</x-layouts.app>
