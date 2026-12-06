@php
    /** @var \Kirby\Cms\Page $page */
    /** @var string|null $searchQuery */
    /** @var \Illuminate\Support\Collection<array-key, \Kirby\Cms\Page> $posts */
@endphp

<x-layouts.app :page="$page" main-width="xl">
    <x-slot:featured></x-slot:featured>

    <form class="bg-white border border-slate-300 shadow-md p-4 md:flex md:space-x-4 items-center">
        <label class="block text-slate-500 font-bold md:text-right mb-1 md:mb-0 whitespace-nowrap" for="search-query">
            Search for:
        </label>
        <input type="search"
               id="search-query"
               autofocus
               class="mb-1 md:mb-0 bg-slate-100 appearance-none border border-slate-300 w-full p-2 text-slate-700 leading-tight focus:outline-hidden focus:bg-slate-50 focus:border-black"
               name="q"
               value="{{ $searchQuery }}">

        <x-button caption="Start" type="submit" />
    </form>

    @if($searchQuery)
        @if($posts->isNotEmpty())
            <h2 class="mt-8 text-xl">
                {{ $posts->count() }} {{ $posts->count() === 1 ? 'search result' : 'search results' }}
            </h2>
            <x-page.cards :items="$posts->all()" />
        @else
            <div class="mt-4">
                Your search for "{{ $searchQuery }}" didn’t return any results.
            </div>
        @endif
    @endif
</x-layouts.app>
