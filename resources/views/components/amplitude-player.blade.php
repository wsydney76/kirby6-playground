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
