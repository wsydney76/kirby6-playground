@props([
    'navPages',
])

<div {{ $attributes }}>
    @foreach ($navPages as $navPage)
        <a href="{{ $navPage->url() }}" @class(['underline' => $navPage->isOpen()])>
            {{ $navPage->title() }}
        </a>
    @endforeach
</div>
