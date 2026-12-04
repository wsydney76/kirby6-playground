@props(['data'])

@php
    $block = $data['block'];
@endphp

<div class="my-8 not-prose">
    @if($block->style()->value() === 'bordersTopBottom')
        <blockquote class="lg:-mx-24 border-t-2 border-b-2 border-slate-900 py-6 text-slate-900 text-center">
            <div class="text-2xl uppercase">
                {{ t('“', '“') }}{!! nl2br(e($block->text())) !!}{{ t('”', '”') }}
            </div>
            @if($block->citation()->isNotEmpty())
                <cite class="block mt-8 text-lg italic">{{ $block->citation() }}</cite>
            @endif
        </blockquote>
    @else
        <x-blocks.quote :data="$data" />
    @endif
</div>
