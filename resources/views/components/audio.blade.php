@props([
    'track',
])

@php
    $file = $track->get('source')->toFile();
    $poster = $track->get('poster')->toFile();
@endphp

@if ($file)
    <div
        {{
            $attributes->class([
                'not-prose my-8 flex overflow-hidden rounded-md bg-slate-950 text-white outline-2 outline-offset-2 outline-transparent',
                'motion-safe:transition-[outline-color] motion-safe:duration-300',
                'has-[[data-current-track=true]]:outline-[color:color-mix(in_srgb,var(--audio-background,var(--color-slate-950))_75%,white)]',
            ])
        }}
        @if($track->get('backgroundcolor')->isNotEmpty()) style="--audio-background: {{ $track->get('backgroundcolor') }}; background-color: var(--audio-background)" @endif
    >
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
                <h2 class="text-2xl font-semibold">{{ $track->get('title')->value() }}</h2>

                <h3 class="mt-2 text-2xl text-white/85">{{ $track->get('artist')->value() }}</h3>

                @if ($track->get('album')->isNotEmpty())
                    <p class="mt-1 text-white/85">{{ $track->get('album')->value() }}</p>
                @endif

                <div class="mt-4 text-sm">
                    <x-nl2br :text="$track->get('description')" />
                </div>

                <x-audio-player :file="$file" :track="$track" />
            </div>
        </div>
    </div>
@endif
