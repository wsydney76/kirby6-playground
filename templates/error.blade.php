@props(['page'])

<x-app :page="$page">
    <div class="prose prose-lg">
        {!! $page->text() !!}
    </div>
</x-app>
