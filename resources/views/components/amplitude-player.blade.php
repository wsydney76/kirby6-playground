@props([
    'file',
    'track',
])

<div
    {{ $attributes->class(['amplitude group/player mt-8 flex flex-wrap items-center gap-3']) }}
    data-url="{{ $file->url() }}"
    data-name="{{ $track->get('title')->value() }}"
    data-artist="{{ $track->get('artist')->value() }}"
    data-album="{{ $track->get('album')->value() }}"
>
    <span class="amplitude-current-time text-sm">0:00</span>
    <input
        type="range"
        class="amplitude-song-slider w-32 accent-white opacity-50 group-has-[.amplitude-play-pause.amplitude-playing]/player:opacity-100"
        min="0"
        max="100"
        value="0"
        step="0.1"
        aria-label="Seek {{ $track->get('title')->value() }}"
        disabled
    />
    <span class="text-sm" data-audio-duration>—</span>

    <div
        class="relative"
        x-data="{ volumeOpen: false }"
        @click.outside="volumeOpen = false"
        @keydown.escape="if (volumeOpen) { $event.stopPropagation(); volumeOpen = false; $refs.volumeButton.focus() }"
    >
        <button
            type="button"
            class="inline-flex size-5 text-white/50"
            x-ref="volumeButton"
            :aria-expanded="volumeOpen"
            @click="volumeOpen = !volumeOpen; if (volumeOpen) $nextTick(() => $refs.volumeSlider.focus())"
        >
            <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="currentColor">
                <path
                    d="M3 9v6h4l5 5V4L7 9H3zm13.5 3a4.5 4.5 0 0 0-2.5-4.03v8.05A4.5 4.5 0 0 0 16.5 12zM14 3.23v2.06a7 7 0 0 1 0 13.42v2.06a9 9 0 0 0 0-17.54z"
                />
            </svg>
            <span class="sr-only">Volume</span>
        </button>
        <div
            class="absolute right-0 bottom-6 bg-[#43434C] p-4"
            hidden
            :hidden="!volumeOpen"
        >
            <input
                type="range"
                class="amplitude-volume-slider"
                aria-label="Volume"
                x-ref="volumeSlider"
                @keydown.enter.prevent.stop="volumeOpen = false; $refs.volumeButton.focus()"
            />
        </div>
    </div>

    <button
        type="button"
        class="amplitude-play-pause group inline-flex size-8 items-center justify-center rounded-full bg-white text-sm font-medium text-slate-950 opacity-70 transition hover:opacity-90 focus:opacity-90"
    >
        <span class="inline-flex group-[.amplitude-playing]:hidden">
            <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="currentColor">
                <path d="M8 5v14l11-7z" />
            </svg>
            <span class="sr-only">Play</span>
        </span>
        <span class="hidden group-[.amplitude-playing]:inline-flex">
            <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="currentColor">
                <path d="M6 5h4v14H6zM14 5h4v14h-4z" />
            </svg>
            <span class="sr-only">Pause</span>
        </span>
        <span class="sr-only">{{ $track->get('title')->value() }}</span>
    </button>
</div>
