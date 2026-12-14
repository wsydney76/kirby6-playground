@props([
    'data',
])

@php
    $block = $data['block'];
@endphp

<x-blocks.quote :data="$data" :attributes="$attributes" />
