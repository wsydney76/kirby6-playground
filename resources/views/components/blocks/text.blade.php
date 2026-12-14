@props([
    'data',
])

@php
    $block = $data['block'];
@endphp

@if ($attributes->isNotEmpty())
    <div {{ $attributes }}>
        {!! markdown($block->text()) !!}
    </div>
@else
    {!! markdown($block->text()) !!}
@endif
