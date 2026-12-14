@props([
    'data',
])

@php
    $block = $data['block'];
    $links = $block->links()->toStructure();
@endphp

@if ($links->isNotEmpty())
    <div
        {{ $attributes->class(['not-prose my-8 space-y-4 md:flex md:flex-wrap md:space-y-0 md:space-x-4']) }}
    >
        @foreach ($links as $link)
            <x-button
                :url="$link->link()->toUrl()"
                :caption="$link->caption()"
                :target="$link->target()->toBool() ? '_blank' : null"
            />
        @endforeach
    </div>
@endif
