@props(['data'])

@php
    $block = $data['block'];
    $fallbackImage = site()->featuredImage()->toFile();
@endphp

<div {{ $attributes->class(['not-prose']) }}>
    @if($block->cardType()->value() === 'page')
        @if($target = $block->page()->toPage())
            <x-card :url="$target->url()" :image="$target->featuredImage()->toFile() ?? $fallbackImage" :target-page="$target">
                <div class="font-semibold text-lg">{{ $target->title() }}</div>
                <div class="mt-2 text-sm">{{ $target->subheading() }}</div>
            </x-card>
        @endif
    @else
        <x-card :url="$block->link()->value()" :image="$block->image()->toFile() ?? $fallbackImage">
            <div class="font-semibold text-lg">{{ $block->heading() }}</div>
            <div class="mt-2 text-sm">{!! $block->subheading() !!}</div>
        </x-card>
    @endif
</div>
