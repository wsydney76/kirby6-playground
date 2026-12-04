@props(['copyright'])

@if($copyright->isNotEmpty())
    <figcaption class="absolute bottom-0 right-0 px-2 py-1 bg-black/50 text-white text-sm">
        {{ t('Photo', 'Photo') }}: {{ $copyright }}
    </figcaption>
@endif
