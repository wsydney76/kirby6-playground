@props([
    'data',
])

@php
    $block = $data['block'];
@endphp

<div {{ $attributes->class(['not-prose my-8']) }}>
    @if ($block->style()->value() === 'bordersTopBottom')
        <blockquote
            class="border-t-2 border-b-2 border-slate-900 py-6 text-center text-slate-900 lg:-mx-24"
        >
            <div class="text-2xl uppercase">“{!! nl2br(e($block->text())) !!}”</div>
            @if ($block->citation()->isNotEmpty())
                <cite class="mt-8 block text-lg italic">{{ $block->citation() }}</cite>
            @endif
        </blockquote>
    @else
        <x-blocks.quote :data="$data" />
    @endif
</div>
