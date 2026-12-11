@props(['data'])

@php
    $block = $data['block'];
@endphp

@if($block->quote()->isNotEmpty())
    <div {{ $attributes->class(['not-prose border-l-4 border-slate-600 py-4 px-8 bg-white']) }}>
        <blockquote>
            <div class="font-bold text-xl">{{ $block->quote() }}</div>
            <footer class="mt-4">
                <figure class="flex items-center">
                    @if($image = $block->image()->toFile())
                        <x-img :image="$image" :transform="['width' => 80, 'height' => 80]" class="rounded-full" />
                    @endif
                    <figcaption class="pl-4">
                        {{ $block->name() }}<br>
                        {{ $block->jobPosition() }}, {{ $block->company() }}
                    </figcaption>
                </figure>
            </footer>
        </blockquote>
    </div>
@endif
