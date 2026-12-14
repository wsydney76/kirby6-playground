@props([
    'data',
])

@php
    $block = $data['block'];
    $component = 'blocks.special.' . \Kirby\Toolkit\Str::kebab($block->blockType()->toString());
@endphp

@if (\Illuminate\Support\Facades\View::exists('components.' . $component))
    <x-dynamic-component
        :component="$component"
        :blocks="$data['blocks']"
        :attributes="$attributes"
    />
@endif
