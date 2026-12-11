@props(['data'])

@php
    $block = $data['block'];
    $links = $block->links()->toStructure();
@endphp

@if($links->isNotEmpty())
    <div {{ $attributes->class(['my-8 not-prose space-y-4 md:flex md:flex-wrap md:space-x-4 md:space-y-0']) }}>
        @foreach($links as $link)
            <x-button :url="$link->link()->toUrl()"
                      :caption="$link->caption()"
                      :target="$link->target()->toBool() ? '_blank' : null" />
        @endforeach
    </div>
@endif
