@props([
    'image',
    'ratio' => 'auto',
    'wide' => false,
    'crop' => false,
])

@php
    $width = option($wide ? 'custom.blockImageWidth.wide' : 'custom.blockImageWidth.default');
    $smallWidth = option('custom.blockImageWidth.small');
    $transform = ['width' => $width, 'crop' => $crop];
    $smallTransform = ['width' => $smallWidth, 'crop' => $crop];

    if (preg_match('~^([1-9][0-9]*)/([1-9][0-9]*)$~', $ratio, $dimensions)) {
        $factor = $dimensions[2] / $dimensions[1];
        $transform['height'] = (int) round($width * $factor);
        $smallTransform['height'] = (int) round($smallWidth * $factor);
    }

    $srcset = ["{$width}w" => $transform, "{$smallWidth}w" => $smallTransform];
@endphp

<x-img :image="$image" :transform="$transform" :srcset="$srcset" :attributes="$attributes" />
