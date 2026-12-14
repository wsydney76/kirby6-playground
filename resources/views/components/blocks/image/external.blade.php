@props([
    'src',
    'alt' => '',
    'ratio' => 'auto',
])

@if (preg_match('~^([1-9][0-9]*)/([1-9][0-9]*)$~', $ratio, $dimensions))
    <div
        {{
            $attributes
                ->class(['not-prose w-full h-0 relative overflow-hidden'])
                ->merge(['style' => 'padding-bottom: ' . ($dimensions[2] / $dimensions[1]) * 100 . '%;'])
        }}
    >
        <img
            class="absolute top-0 left-0 h-full w-full object-cover"
            src="{{ $src }}"
            alt="{{ $alt }}"
        />
    </div>
@else
    <img {{ $attributes->merge(['src' => $src, 'alt' => $alt]) }} />
@endif
