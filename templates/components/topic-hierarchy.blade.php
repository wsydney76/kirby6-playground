@props(['topic'])

@php
    $parent = $topic->parent();
    $hasParentTopic = $parent?->intendedTemplate()->name() === 'topic';
    $children = $topic->children()->values();
@endphp

<div {{ $attributes->class(['flex items-center space-x-4 rtl:space-x-reverse']) }}>
    @if($hasParentTopic || $children)
        @if($hasParentTopic)
            <x-pages-buttons :items="[$parent]" />
            <div>&gt;</div>
        @endif

        <div class="font-semibold text-xl">{{ $topic->title() }}</div>

        @if($children)
            <div>&gt;</div>
            <x-pages-buttons :items="$children" />
        @endif
    @endif
</div>
