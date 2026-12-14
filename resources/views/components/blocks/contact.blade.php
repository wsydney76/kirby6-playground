@props([
    'data',
])

@php
    $block = $data['block'];
@endphp

<x-contact :contact="$block->contact()->toObject()" :attributes="$attributes" />
