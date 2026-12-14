@props([
    'image',
    'transform' => [],
    'srcset' => null,
    'loading' => 'lazy',
    'mode' => 'crop',
])

@php
    $thumbnail = match (true) {
        $mode === 'crop' && isset($transform['width'], $transform['height']) => $image->crop($transform['width'], $transform['height']),
        isset($transform['width']) => $image->resize($transform['width']),
        default => $image,
    };
@endphp

<img
    {{
        $attributes->merge([
            'src' => $thumbnail->url(),
            'alt' => $image->alt()->value() ?? '',
            'width' => $thumbnail->width(),
            'height' => $thumbnail->height(),
            'srcset' => $srcset ? $image->srcset($srcset) : null,
            'loading' => $loading,
        ])
    }}
/>
