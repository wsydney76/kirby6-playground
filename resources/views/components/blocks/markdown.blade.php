@props([
    'data',
])

@php
    $block = $data['block'];
@endphp

@if ($attributes->isNotEmpty())
    <div {{ $attributes }}>
        {!! markdown($block->text()->value(), ['safe' => true]) !!}
    </div>
@else
    {!! markdown($block->text()->value(), ['safe' => true]) !!}
@endif
