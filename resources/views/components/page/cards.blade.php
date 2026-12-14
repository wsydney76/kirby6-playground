@props([
    'items',
    'pagination' => null,
])

@if ($items)
    @php
        $fallbackImage = site()
            ->featuredImage()
            ->toFile();
    @endphp

    <x-cards :attributes="$attributes">
        @foreach ($items as $item)
            @php
                $blocks = $item->bodyContent()->toBlocks();
                $excerpt = $blocks->findBy('type', 'text') ?? $blocks->findBy('type', 'list');
            @endphp

            <x-card
                :url="$item->url()"
                :image="$item->featuredImage()->toFile() ?? $fallbackImage"
                :target-page="$item"
            >
                <div class="text-lg font-semibold">{{ $item->title() }}</div>
                @if ($excerpt)
                    <div class="mt-2 text-sm">
                        {{ \Kirby\Toolkit\Str::short( strip_tags($excerpt->text()->kt()->toString(),), 120,) }}
                    </div>
                @endif
            </x-card>
        @endforeach
    </x-cards>

    <x-pagination :pagination="$pagination" />
@else
    <div {{ $attributes }}>Nothing found.</div>
@endif
