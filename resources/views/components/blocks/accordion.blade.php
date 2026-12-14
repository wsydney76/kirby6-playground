@props([
    'data',
])

@php
    $block = $data['block'];
@endphp

<div {{ $attributes->class(['my-8 space-y-4']) }}>
    @foreach ($block->items()->toStructure() as $item)
        <details class="rounded-sm border border-slate-300 bg-white p-4 shadow-md">
            <summary class="font-bold">{{ $item->summary() }}</summary>
            <div class="mt-4 ml-4">{{ $item->details() }}</div>
        </details>
    @endforeach
</div>
