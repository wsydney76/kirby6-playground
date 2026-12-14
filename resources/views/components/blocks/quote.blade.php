@props([
    'data',
])

@php
    $block = $data['block'];
@endphp

<blockquote {{ $attributes->class(['border-l-4 border-slate-400 px-8 py-2']) }}>
    <div class="font-serif text-lg font-semibold text-slate-600">
        “{!! nl2br(e($block->text())) !!}”
    </div>
    @if ($block->citation()->isNotEmpty())
        <cite class="mt-4 block text-lg text-slate-900 italic">{{ $block->citation() }}</cite>
    @endif
</blockquote>
