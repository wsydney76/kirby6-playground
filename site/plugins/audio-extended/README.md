# Audio block and field

The plugin registers an `audioextended` block for Kirby's Blocks field and an `audio` field for pages that need a standalone player. Both store the same track data and can share a frontend renderer.

## Blueprint setup

Use this as a page blueprint, or merge the field definitions into an existing blueprint.

```yaml
title: Audio page

fields:
  bodyContent:
    label: Content
    type: blocks
    fieldsets:
      - text
      - audioextended

  audioTrack:
    label: Standalone Audio
    type: audio
    # showPreview: false
```

Add `showPreview: false` to the `audioTrack` field if you want to render the generic fields instead of the Vue preview.

If the page already uses a Blocks field, append `audioextended` to its existing `fieldsets` list or to the list inside one of its groups.

The plugin supplies the [block blueprint](blueprints/blocks/audio.yml), the [shared field definition](blueprints/fields/audio.yml), and the file blueprints used by the pickers. The source picker lists MP3 files on the current page with the [`audio` file template](blueprints/files/audio.yml). The poster picker lists images on that page with the [`poster` file template](blueprints/files/poster.yml), which accepts JPEG, PNG, and WebP. Uploading through a picker applies its file template. Assign these templates to any existing files you want to select.

## Frontend rendering

The Audio field is a subclass of the [Object field](https://getkirby.com/docs/reference/panel/fields/object#how-to-use-in-templates-snippets).

Retrieve audio data from a page or block via the `toObject()` method, e.g. `$page->audioTrack()->toObject()` or `$block->audio()->toObject()`.

### Blade example

```blade
<x-audio :track="$page->audioTrack()->toObject()" />
<x-audio :track="$block->audio()->toObject()" />
```

```blade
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
                <h2 class="text-2xl font-semibold">{{ $track->get('title')->esc() }}</h2>

                <h3 class="mt-2 text-2xl text-white/85">{{ $track->get('artist')->esc() }}</h3>

                @if($track->get('album')->isNotEmpty())
                    <p class="mt-1 text-white/85">{{ $track->get('album')->esc() }}</p>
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
```
