@php
    /** @var \Kirby\Cms\Page $page */
    /** @var \Kirby\Cms\Page|null $latestPost */
    /** @var \Illuminate\Support\Collection<array-key, \Kirby\Cms\Page> $posts */
    /** @var \Kirby\Toolkit\Pagination|null $pagination */
@endphp

<x-layouts.app
    :page="$page"
    main-width="xl"
    :featured-image="$latestPost?->featuredImage()->toFile()"
>
    <x-page.blocks :page="$page" />
    <x-page.cards :items="$posts->all()" :pagination="$pagination" />
</x-layouts.app>
