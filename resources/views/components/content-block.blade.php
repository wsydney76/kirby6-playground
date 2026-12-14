@props([
    'data',
])

@php
    $component = 'blocks.' . \Kirby\Toolkit\Str::kebab($data['block']->type());
@endphp

{{-- Keep Kirby blocks in the data array so Blade does not cast them to HTML when binding attributes. --}}
@if (\Illuminate\Support\Facades\View::exists('components.' . $component))
    <x-dynamic-component :component="$component" :data="$data" :attributes="$attributes" />
@endif
