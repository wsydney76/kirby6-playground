@props([
    'data',
])

@php
    $block = $data['block'];
@endphp

@if ($attributes->isNotEmpty())
    <div {{ $attributes }}>
        {!! $block->text()->kt() !!}
    </div>
@else
    {!! $block->text()->kt() !!}
@endif
