@props(['data'])

@php
    $block = $data['block'];
    $file = $block->source()->toFile();
    $poster = $block->poster()->toFile();
@endphp

@if($file)
    <div {{ $attributes->class(['not-prose my-8 flex bg-slate-950 rounded-md overflow-hidden text-white']) }}
    @if($block->backgroundcolor()) style="background-color: {{ $block->backgroundcolor() }}" @endif
    >
        @if($poster)
            <figure class="shrink-0">
                <x-img :image="$poster" :transform="['width' => 200, 'height' => 250]"
                       class="object-cover object-center w-full h-full"/>
            </figure>
        @endif
        <div class="px-8 py-4 flex items-center">
            <div>
                <h2 class="text-2xl font-semibold">{{ $block->title()->esc() }}</h2>

                <h3 class="mt-2 text-2xl text-slate-300"
                    @if($block->backgroundcolor())
                        style="color: oklch(from {{ $block->backgroundcolor() }} calc(l + 0.75) c h);"
                    @endif
                >{{ $block->artist()->esc() }}</h3>

                @if($block->album()->isNotEmpty())
                    <p class="mt-1 text-slate-300"
                        @if($block->backgroundcolor())
                            style="color: oklch(from {{ $block->backgroundcolor() }} calc(l + 0.75) c h);"
                        @endif
                    >{{ $block->album()->esc() }}</p>
                @endif

                <div class="mt-4 text-sm"><x-nl2br :text="$block->description()->esc()"/></div>

                <audio
                    class="mt-8 h-8 max-w-full rounded-full bg-(--audio-player-background) sm:max-w-none [&::-webkit-media-controls-panel]:bg-(--audio-player-background)"
                    style="--audio-player-background: color-mix(in srgb, {{ $block->backgroundcolor()->or('#020617')->esc() }} 25%, white);"
                    controls
                >
                    <source src="{{ $file->url() }}" type="{{ $file->mime() }}">
                    Your browser does not support the <code>audio</code> element.
                </audio>
            </div>
        </div>
    </div>
@endif

@pushOnce('scripts')
<script>
    document.addEventListener('play', function(e) {
        var allAudios = document.getElementsByTagName('audio');
        for(var i = 0; i < allAudios.length; i++) {
            if(allAudios[i] !== e.target) {
                allAudios[i].pause();
                allAudios[i].currentTime = 0; // Optionally reset the audio to the start
            }
        }
    }, true);
</script>
@endpushOnce
