@props([
    'copyright',
])

@if ($copyright->isNotEmpty())
    <figcaption
        {{ $attributes->class(['absolute right-0 bottom-0 bg-black/50 px-2 py-1 text-sm text-white']) }}
    >
        Photo: {{ $copyright }}
    </figcaption>
@endif
