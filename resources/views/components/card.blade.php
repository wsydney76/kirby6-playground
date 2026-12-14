@props([
    'url',
    'image' => null,
    'targetPage' => null,
])

<a
    {{ $attributes->class(['group block border border-slate-300 bg-white hover:bg-slate-100 transition-colors shadow-md max-w-[400px]'])->merge(['href' => $url]) }}
>
    @if ($image)
        <figure class="relative overflow-hidden">
            <x-img
                :image="$image"
                :transform="option('custom.transforms.card')"
                class="transition group-hover:scale-105"
            />
            <x-copyright-overlay :copyright="$image->copyright()" />
        </figure>
    @endif

    <div class="p-4">
        {{ $slot }}

        @if ($targetPage && $targetPage->intendedTemplate()->name() === 'post')
            <x-post.card-content :target-page="$targetPage" />
        @endif
    </div>
</a>
