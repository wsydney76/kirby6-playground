@props([
    'data',
])

@php
    $block = $data['block'];
    $level = $block->level()->value();
    $level = in_array($level, ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'], true) ? $level : 'h2';
    $id = \Kirby\Toolkit\Str::kebab($block->text()->toString());
@endphp

<{{ $level }} {{ $attributes->merge(['id' => $id]) }}>
    {!! $block->text()->inline() !!}
</{{ $level }}>
