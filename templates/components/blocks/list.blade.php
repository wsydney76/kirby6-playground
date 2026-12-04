@props(['data'])

@php
    $block = $data['block'];
@endphp

{!! $block->text()->kt() !!}
