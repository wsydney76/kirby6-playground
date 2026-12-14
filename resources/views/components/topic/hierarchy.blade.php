@props([
    'topic',
])

@php
    $parent = $topic->parent();
    $hasParentTopic = $parent?->intendedTemplate()->name() === 'topic';
    $children = $topic->children()->values();
@endphp

<div {{ $attributes->class(['flex items-center space-x-4 rtl:space-x-reverse']) }}>
    @if ($hasParentTopic || $children)
        @if ($hasParentTopic)
            <x-page.buttons :items="[$parent]" />
            <div>&gt;</div>
        @endif

        <div class="text-xl font-semibold">{{ $topic->title() }}</div>

        @if ($children)
            <div>&gt;</div>
            <x-page.buttons :items="$children" />
        @endif
    @endif
</div>
