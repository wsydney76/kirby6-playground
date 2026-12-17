@props([
    'file',
    'track',
])

@php
    use Illuminate\Support\Js;
    $song = [
        'url' => $file->url(),
        'name' => (string) $track->get('title')->value(),
        'artist' => (string) $track->get('artist')->value(),
        'album' => (string) $track->get('album')->value(),
    ];
@endphp

<div
    {{ $attributes->class(['mt-8 flex flex-wrap items-center gap-3']) }}
    x-data="audioPlayer({{ Js::from($song) }})"
    :data-current-track="isCurrentTrack"
>
    <span class="text-sm" x-text="elapsedLabel">00:00</span>
    <input
        type="range"
        class="w-32 cursor-pointer accent-white"
        :class="playing ? 'opacity-80' : 'opacity-50'"
        min="0"
        max="100"
        value="0"
        step="0.1"
        aria-label="Seek {{ $song['name'] }}"
        :value="percentage"
        @input="scrub($event.target.valueAsNumber)"
        @change="seek($event.target.valueAsNumber)"
        @click="seek($event.target.valueAsNumber)"
    />
    <span class="text-sm" x-text="durationLabel">—</span>

    <div
        class="relative"
        @click.outside="volumeOpen = false"
        @keydown.escape="dismissVolume($event)"
    >
        <button
            type="button"
            class="mt-2 inline-flex size-5 cursor-pointer text-white/50 transition-colors hover:text-white/80"
            x-ref="volumeButton"
            :aria-expanded="volumeOpen"
            @click="toggleVolume()"
        >
            <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="currentColor">
                <path
                    d="M3 9v6h4l5 5V4L7 9H3zm13.5 3a4.5 4.5 0 0 0-2.5-4.03v8.05A4.5 4.5 0 0 0 16.5 12zM14 3.23v2.06a7 7 0 0 1 0 13.42v2.06a9 9 0 0 0 0-17.54z"
                />
                <path
                    d="M3 3l18 18"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    style="display: none"
                    x-show="volume === 0"
                />
            </svg>
            <span class="sr-only">Volume</span>
        </button>
        <div
            class="absolute right-0 bottom-6 mb-1 flex gap-1 bg-white/30 px-2 py-1"
            hidden
            :hidden="!volumeOpen"
        >
            <button
                type="button"
                class="inline-flex size-5 shrink-0 cursor-pointer"
                :aria-label="volume > 0 ? 'Mute' : 'Unmute'"
                @click="toggleMute()"
            >
                <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M3 9v6h4l5 5V4L7 9H3zm13.5 3a4.5 4.5 0 0 0-2.5-4.03v8.05A4.5 4.5 0 0 0 16.5 12zM14 3.23v2.06a7 7 0 0 1 0 13.42v2.06a9 9 0 0 0 0-17.54z"
                    />
                    <path
                        d="M3 3l18 18"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        style="display: none"
                        x-show="volume === 0"
                    />
                </svg>
            </button>
            <input
                type="range"
                class="cursor-pointer"
                aria-label="Volume"
                x-ref="volumeSlider"
                :value="volume"
                @input="setVolume($event.target.valueAsNumber)"
                @keydown.enter.prevent="dismissVolume($event)"
            />
        </div>
    </div>

    <div class="flex shrink-0 items-center gap-1">
        <button
            type="button"
            class="inline-flex size-6 items-center justify-center rounded-full text-white/60 transition-colors focus-visible:text-white enabled:cursor-pointer enabled:hover:text-white disabled:opacity-40"
            aria-label="Previous track"
            style="display: none"
            x-show="$store.audioPlaylist.players.size > 1"
            :disabled="!isCurrentTrack"
            @click="playAdjacentTrack(-1)"
        >
            <svg aria-hidden="true" class="size-3.5" viewBox="0 0 24 24" fill="currentColor">
                <path d="M5 5h2v14H5zm14 0v14L8 12z" />
            </svg>
        </button>

        <button
            type="button"
            class="inline-flex size-8 cursor-pointer items-center justify-center rounded-full bg-white text-sm font-medium text-slate-950 opacity-70 transition hover:opacity-90 focus:opacity-90"
            aria-label="Play {{ $song['name'] }}"
            :aria-label="playLabel"
            @click="togglePlayback()"
        >
            <svg
                aria-hidden="true"
                class="size-5"
                viewBox="0 0 24 24"
                fill="currentColor"
                x-show="!playing"
            >
                <path d="M8 5v14l11-7z" />
            </svg>
            <svg
                aria-hidden="true"
                class="size-5"
                viewBox="0 0 24 24"
                fill="currentColor"
                style="display: none"
                x-show="playing"
            >
                <path d="M6 5h4v14H6zM14 5h4v14h-4z" />
            </svg>
        </button>

        <button
            type="button"
            class="inline-flex size-6 items-center justify-center rounded-full text-white/60 transition-colors focus-visible:text-white enabled:cursor-pointer enabled:hover:text-white disabled:opacity-40"
            aria-label="Next track"
            style="display: none"
            x-show="$store.audioPlaylist.players.size > 1"
            :disabled="!isCurrentTrack"
            @click="playAdjacentTrack(1)"
        >
            <svg aria-hidden="true" class="size-3.5" viewBox="0 0 24 24" fill="currentColor">
                <path d="M17 5h2v14h-2zM5 5l11 7-11 7z" />
            </svg>
        </button>
    </div>
</div>
