@props(['data'])

@php
    $block = $data['block'];
@endphp

@if($attributes->isNotEmpty())
    <div {{ $attributes }}>
@endif
{!! markdown($block->text()->value(), ['safe' => true]) !!}
@if($attributes->isNotEmpty())
    </div>
@endif
