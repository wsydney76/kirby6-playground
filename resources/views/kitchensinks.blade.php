@php
    /** @var \Kirby\Cms\Page $page */
    $demos = $page
        ->children()
        ->listed()
        ->filterBy('intendedTemplate', 'kitchensink')
        ->sortBy('date', 'desc');
@endphp

<x-layouts.app :page="$page">
    @if ($demos->isNotEmpty())
        <x-page.list :items="$demos->values()" />
    @else
        <p>No kitchen sink demos yet.</p>
    @endif
</x-layouts.app>
