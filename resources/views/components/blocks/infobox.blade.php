@props(['data'])

@php
    $block = $data['block'];
    $styles = [
        'info' => ['bg-blue-200 border-blue-700 text-blue-900', 'chat'],
        'success' => ['bg-green-200 border-green-700 text-green-900', 'success-circle'],
        'notice' => ['bg-yellow-200 border-yellow-700 text-yellow-900', 'info'],
        'alert' => ['bg-red-200 border-red-700 text-red-900', 'warning'],
    ];
    [$classes, $icon] = $styles[$block->infoboxtype()->value()] ?? $styles['info'];
@endphp

@if($block->text()->isNotEmpty())
    <div {{ $attributes->class(['not-prose my-8']) }}>
        <div class="flex items-center space-x-4 px-4 py-2 rounded-sm border {{ $classes }}">
            <div class="shrink-0">
                <x-dynamic-component :component="'icons.' . $icon" />
            </div>
            <div>{!! $block->text() !!}</div>
        </div>
    </div>
@endif
