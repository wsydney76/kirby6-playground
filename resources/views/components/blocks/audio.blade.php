@props([
    'data',
])

@php
    $block = $data['block'];
    $file = $block->source()->toFile();
    $poster = $block->poster()->toFile();
@endphp

@if ($file)
    <div class="not-prose my-8 flex bg-slate-950 text-white">
        @if ($poster)
            <figure class="shrink-0">
                <x-img
                    :image="$poster"
                    :transform="['width' => 200, 'height' => 250]"
                    class="h-full w-full object-cover object-center"
                />
            </figure>
        @endif

        <div class="flex items-center px-8 py-4">
            <div>
                <h2 class="text-2xl font-semibold">{{ $block->title() }}</h2>
                <h3 class="mt-2 text-2xl text-slate-300">{{ $block->subtitle() }}</h3>
                <div class="mt-4 text-sm">{!! nl2br($block->description()) !!}</div>
                <audio
                    class="mt-8 h-8"
                    @if($block->controls()->isTrue()) controls @endif
                    @if($block->autoplay()->isTrue()) autoplay @endif
                >
                    <source src="{{ $file->url() }}" type="{{ $file->mime() }}" />
                    Your browser does not support the
                    <code>audio</code>
                    element.
                </audio>
            </div>
        </div>
    </div>
@endif
