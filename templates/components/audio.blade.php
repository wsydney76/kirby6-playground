@props(['track'])

@php
    $file = $track->get('source')->toFile();
    $poster = $track->get('poster')->toFile();
@endphp

@if($file)
    <div {{ $attributes->class(['not-prose my-8 flex bg-slate-950 rounded-md overflow-hidden text-white']) }}
         @if($track->get('backgroundcolor')->isNotEmpty()) style="background-color: {{ $track->get('backgroundcolor') }}" @endif
    >
        @if($poster)
            <figure class="shrink-0">
                <x-img :image="$poster" :transform="['width' => 200, 'height' => 250]"
                       class="object-cover object-center w-full h-full"/>
            </figure>
        @endif
        <div class="px-8 py-4 flex items-center">
            <div>
                <h2 class="text-2xl font-semibold">{{ $track->get('title')->value() }}</h2>

                <h3 class="mt-2 text-2xl text-white/85">{{ $track->get('artist')->value() }}</h3>

                @if($track->get('album')->isNotEmpty())
                    <p class="mt-1 text-white/85">{{ $track->get('album')->value() }}</p>
                @endif

                <div class="mt-4 text-sm">
                    <x-nl2br :text="$track->get('description')"/>
                </div>

                <audio
                    class="mt-8 h-8 max-w-full rounded-full bg-(--audio-player-background) sm:max-w-none [&::-webkit-media-controls-panel]:bg-(--audio-player-background)"
                    style="--audio-player-background: color-mix(in srgb, {{ $track->get('backgroundcolor')->or('#020617')->esc() }} 25%, white);"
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
        document.addEventListener('play', (e) => {
            document.querySelectorAll('audio').forEach((audio) => {
                if (audio !== e.target) audio.pause();
            });
        }, true);
    </script>
@endpushOnce
