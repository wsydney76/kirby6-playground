@props(['data'])

@php
    $block = $data['block'];
    $width = $block->width()->or('default')->value();
    $bgcolor = $block->bgcolor()->value();
    $bgcolorwidth = $block->bgcolorwidth()->or('default')->value();

    if (!$bgcolor) {
        $bgcolorwidth = 'default';
    } elseif ($width === 'full') {
        $bgcolorwidth = 'full';
    }

    $classes = [
        'wide' => 'lg:-mx-24',
        'max' => 'xl:-mx-56 lg:-mx-24',
        'slim' => 'lg:mx-24',
    ];
    $layouts = $block->layout()->toLayouts();
    $widthClass = $classes[$width] ?? '';
@endphp

@if($bgcolorwidth === 'default' && ($bgcolor || $widthClass))
    <div class="{{ $widthClass }} {{ $bgcolor ? 'p-8' : 'my-8' }}" @if($bgcolor) style="background-color: {{ $bgcolor }}" @endif>
        <x-layouts :layouts="$layouts" />
    </div>
@elseif($width === 'full')
    <div class="full-width {{ $bgcolor ? 'p-8' : 'px-8 my-8' }}" @if($bgcolor) style="background-color: {{ $bgcolor }}" @endif>
        <x-layouts :layouts="$layouts" />
    </div>
@elseif($bgcolorwidth === 'full' && $bgcolor)
    <div class="full-width p-8" style="background-color: {{ $bgcolor }}">
        <div class="max-w-(--breakpoint-md) mx-auto">
            <div class="{{ $widthClass }}">
                <x-layouts :layouts="$layouts" />
            </div>
        </div>
    </div>
@else
    <div class="my-8">
        <x-layouts :layouts="$layouts" />
    </div>
@endif
