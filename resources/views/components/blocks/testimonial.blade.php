@props([
    'data',
])

@php
    $block = $data['block'];
@endphp

@if ($block->quote()->isNotEmpty())
    <div {{ $attributes->class(['not-prose border-l-4 border-slate-600 bg-white px-8 py-4']) }}>
        <blockquote>
            <div class="text-xl font-bold">{{ $block->quote() }}</div>
            <footer class="mt-4">
                <figure class="flex items-center">
                    @if ($image = $block->image()->toFile())
                        <x-img
                            :image="$image"
                            :transform="['width' => 80, 'height' => 80]"
                            class="rounded-full"
                        />
                    @endif

                    <figcaption class="pl-4">
                        {{ $block->name() }}
                        <br />
                        {{ $block->jobPosition() }}, {{ $block->company() }}
                    </figcaption>
                </figure>
            </footer>
        </blockquote>
    </div>
@endif
