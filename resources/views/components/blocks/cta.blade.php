@props([
    'data',
])

@php
    $block = $data['block'];
@endphp

<div {{ $attributes->class(['cta']) }}>
    @if ($block->heading()->isNotEmpty())
        <h2>{{ $block->heading() }}</h2>
    @endif

    @if ($block->image()->isNotEmpty())
        <x-blocks.layout-image :data="$data" />
    @endif

    @if ($block->body()->isNotEmpty())
        {!! $block->body() !!}
    @endif

    @if ($target = $block->target()->toPage())
        <div class="mt-8">
            <a
                class="inline-block rounded-xl border border-slate-300 bg-blue-700 px-3 py-1.5 font-normal text-white no-underline shadow-md transition-colors hover:bg-blue-500"
                href="{{ $target->url() }}"
            >
                {{ $block->caption()->or($target->title()->value()) }}
            </a>
        </div>
    @endif
</div>
