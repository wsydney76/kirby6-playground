@props([
    'data',
])

@php
    $block = $data['block'];
    $span = $data['span'] ?? 12;
@endphp

@if ($image = $block->image()->toFile())
    @php
        $columnWidth = ($span / 12) * 1200;
    @endphp

    <x-img
        :image="$image"
        :transform="option('custom.transforms.layoutImage')"
        :srcset="option('custom.srcsets.layoutImage')"
        :sizes="'(max-width: 1024px) 100vw, ' . $columnWidth . 'px'"
        :attributes="$attributes->class(['object-cover object-center w-full h-full'])"
    />
@endif
