@props(['data'])

@php
    $block = $data['block'];
    $span = $data['span'] ?? 12;
@endphp

@if($image = $block->image()->toFile())
    @php
        $columnWidth = $span / 12 * 1200;
    @endphp
    <figure {{ $attributes->class(['my-4 relative']) }}>
        <x-img :image="$image"
               :transform="option('custom.transforms.layoutImage')"
               :srcset="option('custom.srcsets.layoutImage')"
               :sizes="'(max-width: 1024px) 100vw, ' . $columnWidth . 'px'"
               class="w-full" />
        <x-copyright-overlay :copyright="$image->copyright()" />
    </figure>
@endif
