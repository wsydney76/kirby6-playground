@php
    /** @var \Kirby\Cms\Page $page */
@endphp

<x-layouts.app :page="$page">
    <div class="prose prose-lg">
        {!! $page->text() !!}
    </div>
</x-layouts.app>
