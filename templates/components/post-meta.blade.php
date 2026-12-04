@props(['post'])

@php
    $author = $post->author();
    $image = $author?->avatar();
@endphp

<x-box>
    <section class="flex space-x-4 rtl:space-x-reverse items-center">
        @if($image)
            <x-img :image="$image" :transform="['width' => 40, 'height' => 40]" class="rounded-full" />
        @endif

        <div>
            {{ t('Published on', 'Published on') }}
            @if($post->date()->isNotEmpty())
                {{ $post->date()->toDate(site()->shortDateFormat()->or('d.m.Y')->value()) }}
            @endif
            @if($author)
                {{ t('by', 'by') }} {{ $author->nameOrEmail() }}
            @endif
        </div>
    </section>
</x-box>
