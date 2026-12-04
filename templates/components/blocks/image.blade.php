@props(['data'])

@php
    $block = $data['block'];
    $external = $block->location()->value() === 'web' && $block->src()->isNotEmpty();
    $image = $external ? null : $block->image()->toFile();
    $ratio = $block->ratio()->or('auto')->value();
    $wide = $block->wide()->isTrue();
@endphp

<figure @class(['lg:-mx-24' => $wide])>
    @if($external)
        <x-external-image :src="$block->src()->value()" :alt="$block->alt()->value()" :ratio="$ratio" />
    @elseif($image)
        <x-site-image :image="$image" :ratio="$ratio" :wide="$wide" :crop="$block->crop()->isTrue()" />
    @endif

    @if($block->caption()->isNotEmpty() || $image?->copyright()->isNotEmpty())
        <figcaption class="flex justify-between">
            <div>{{ $block->caption() }}</div>
            @if($image?->copyright()->isNotEmpty())
                <div class="text-sm text-slate-500">({{ t('Photo', 'Photo') }}: {{ $image->copyright() }})</div>
            @endif
        </figcaption>
    @endif
</figure>
