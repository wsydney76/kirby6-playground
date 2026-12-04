@php
    /** @var \Kirby\Cms\Page $page */
@endphp

<x-app :page="$page">
    <div class="prose prose-lg">
        {!! $page->text() !!}
    </div>
</x-app>
