@props([
    'post',
])

@php
    $author = $post->author();
    $image = $author?->avatar();
@endphp

<x-box :attributes="$attributes">
    <section class="flex items-center space-x-4 rtl:space-x-reverse">
        @if ($image)
            <x-img
                :image="$image"
                :transform="['width' => 40, 'height' => 40]"
                class="rounded-full"
            />
        @endif

        <div>
            Published on
            @if ($post->date()->isNotEmpty())
                {{ $post->date()->toDate( site()->shortDateFormat()->or('d.m.Y')->value(),) }}
            @endif

            @if ($author)
                by {{ $author->nameOrEmail() }}
            @endif
        </div>
    </section>
</x-box>
