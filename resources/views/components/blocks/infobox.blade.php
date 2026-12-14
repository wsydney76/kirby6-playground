@props([
    'data',
])

@php
    $block = $data['block'];
    $styles = [
        'info' => ['border-blue-700 bg-blue-200 text-blue-900', 'chat'],
        'success' => ['border-green-700 bg-green-200 text-green-900', 'success-circle'],
        'notice' => ['border-yellow-700 bg-yellow-200 text-yellow-900', 'info'],
        'alert' => ['border-red-700 bg-red-200 text-red-900', 'warning'],
    ];
    [$classes, $icon] = $styles[$block->infoboxtype()->value()] ?? $styles['info'];
@endphp

@if ($block->text()->isNotEmpty())
    <div {{ $attributes->class(['not-prose my-8']) }}>
        <div class="{{ $classes }} flex items-center space-x-4 rounded-sm border px-4 py-2">
            <div class="shrink-0">
                <x-dynamic-component :component="'icons.' . $icon" />
            </div>
            <div>{!! $block->text() !!}</div>
        </div>
    </div>
@endif
