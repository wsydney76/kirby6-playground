@props(['data'])

@php
    $block = $data['block'];
@endphp

{!! markdown($block->text()->value(), ['safe' => true]) !!}
