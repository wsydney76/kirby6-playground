@props(['data'])

@php
    $block = $data['block'];
@endphp

<blockquote class="border-l-4 border-slate-400 px-8 py-2">
    <div class="font-semibold font-serif text-lg text-slate-600">
        {{ t('“', '“') }}{!! nl2br(e($block->text())) !!}{{ t('”', '”') }}
    </div>
    @if($block->citation()->isNotEmpty())
        <cite class="block mt-4 text-lg text-slate-900 italic">{{ $block->citation() }}</cite>
    @endif
</blockquote>
