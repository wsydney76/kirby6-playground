@props([
    'data',
])

@php
    $block = $data['block'];
@endphp

@if ($image = $block->image()->toFile())
    @php
        $transform = option('custom.transforms.fullwidthImage');
        $heightPercent = $block
            ->content()
            ->get('heightpercent')
            ->value();
        if (is_numeric($heightPercent)) {
            $transform['height'] = (int) round(($transform['width'] * min(60, max(15, $heightPercent))) / 100);
        }

        $tag = $block->tag()->value();
        $tag = in_array($tag, ['h2', 'h3', 'div'], true) ? $tag : 'div';
    @endphp

    <div {{ $attributes->class(['relative full-width']) }}>
        <x-img :image="$image" :transform="$transform" />

        @if ($block->caption()->isNotEmpty())
            <div
                @class(['not-prose absolute inset-0 flex items-center justify-center', 'bg-black/30' => $block->darken()->toBool()])
            >
                {{-- Avoid PhpStorm syntax error when using <{{ $tag }}... --}}

                @if ($tag === 'h2')
                    <h2 class="text-2xl font-semibold tracking-wider text-white lg:text-5xl">
                        {{ $block->caption() }}
                    </h2>
                @elseif ($tag === 'h3')
                    <h3 class="text-2xl font-semibold tracking-wider text-white lg:text-5xl">
                        {{ $block->caption() }}
                    </h3>
                @else
                    <div class="text-2xl font-semibold tracking-wider text-white lg:text-5xl">
                        {{ $block->caption() }}
                    </div>
                @endif
            </div>
        @endif

        <x-copyright-overlay :copyright="$image->copyright()" />
    </div>
@endif
