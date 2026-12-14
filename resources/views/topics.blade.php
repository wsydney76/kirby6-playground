@php
    /** @var \Kirby\Cms\Page $page */
    /** @var \Illuminate\Support\Collection<array-key, \Kirby\Cms\Page> $topics */
@endphp

<x-layouts.app :page="$page">
    <x-page.blocks :page="$page" />

    <div class="prose prose-lg">
        <ul>
            @foreach ($topics as $topic)
                <li>
                    <a href="{{ $topic->url() }}">{{ $topic->title() }}</a>
                    @if ($topic->hasChildren())
                        <ul>
                            @foreach ($topic->children() as $child)
                                <li><a href="{{ $child->url() }}">{{ $child->title() }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</x-layouts.app>
