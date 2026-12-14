@props([
    'data',
])

@php
    $block = $data['block'];
    $width = $block
        ->width()
        ->or('default')
        ->value();
    $bgcolor = $block->bgcolor()->value();
    $bgcolorwidth = $block
        ->bgcolorwidth()
        ->or('default')
        ->value();

    if (! $bgcolor) {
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
    $backgroundStyle = $bgcolor ? 'background-color: ' . $bgcolor . ';' : null;
@endphp

@if ($bgcolorwidth === 'default' && ($bgcolor || $widthClass))
    <div
        {{ $attributes->class([$widthClass, $bgcolor ? 'p-8' : 'my-8'])->merge(['style' => $backgroundStyle]) }}
    >
        <x-layouts :layouts="$layouts" />
    </div>
@elseif ($width === 'full')
    <div
        {{ $attributes->class(['full-width', $bgcolor ? 'p-8' : 'px-8 my-8'])->merge(['style' => $backgroundStyle]) }}
    >
        <x-layouts :layouts="$layouts" />
    </div>
@elseif ($bgcolorwidth === 'full' && $bgcolor)
    <div {{ $attributes->class(['full-width p-8'])->merge(['style' => $backgroundStyle]) }}>
        <div class="mx-auto max-w-(--breakpoint-md)">
            <div class="{{ $widthClass }}">
                <x-layouts :layouts="$layouts" />
            </div>
        </div>
    </div>
@else
    <div {{ $attributes->class(['my-8']) }}>
        <x-layouts :layouts="$layouts" />
    </div>
@endif
