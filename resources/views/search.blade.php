@php
    /** @var \Kirby\Cms\Page $page */
    /** @var string|null $searchQuery */
    /** @var \Illuminate\Support\Collection<array-key, \Kirby\Cms\Page> $posts */
@endphp

<x-layouts.app :page="$page" main-width="xl">
    <x-slot:featured></x-slot>

    <form class="items-center border border-slate-300 bg-white p-4 shadow-md md:flex md:space-x-4">
        <label
            class="mb-1 block font-bold whitespace-nowrap text-slate-500 md:mb-0 md:text-right"
            for="search-query"
        >
            Search for:
        </label>
        <input
            type="search"
            id="search-query"
            autofocus
            class="mb-1 w-full appearance-none border border-slate-300 bg-slate-100 p-2 leading-tight text-slate-700 focus:border-black focus:bg-slate-50 focus:outline-hidden md:mb-0"
            name="q"
            value="{{ $searchQuery }}"
        />

        <x-button caption="Start" type="submit" />
    </form>

    @if ($searchQuery)
        @if ($posts->isNotEmpty())
            <h2 class="mt-8 text-xl">
                {{ $posts->count() }}
                {{ $posts->count() === 1 ? 'search result' : 'search results' }}
            </h2>
            <x-page.cards :items="$posts->all()" />
        @else
            <div class="mt-4">Your search for "{{ $searchQuery }}" didn’t return any results.</div>
        @endif
    @endif
</x-layouts.app>
