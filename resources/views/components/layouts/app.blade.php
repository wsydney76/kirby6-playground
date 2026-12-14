@props([
    'page' => null,
    'site' => null,
    'pages' => null,
    'title' => null,
    'featuredImage' => null,
    'mainWidth' => 'md',
    'pageNav' => false,
    'prev' => null,
    'next' => null,
])

@php
    $site ??= site();
    $pages ??= $site->children();
    $title ??= $page?->title() ?? 'Untitled';
    $featuredImage ??= $page?->featuredImage()->toFile() ?? $site->featuredImage()->toFile();
    $widthClasses = [
        'md' => 'max-w-(--breakpoint-md) mx-auto',
        'xl' => 'max-w-(--breakpoint-xl) mx-auto',
    ];
@endphp
        <!DOCTYPE html>
<html {{ $attributes->merge(['lang' => 'en', 'dir' => 'ltr', 'style' => 'overflow-y: scroll;']) }}>
<x-layouts.head :title="$title" :site-title="$site->title()"/>

@isset($body)
    {{ $body }}
@else
    <body class="bg-slate-50 text-slate-900 px-4 w-full overflow-x-hidden">
    @isset($header)
        {{ $header }}
    @else
        <a href="#content" class="sr-only focus:not-sr-only">Jump to content</a>

        <header class="mb-8 max-w-(--breakpoint-xl) mx-auto">
            <x-layouts.nav :site="$site" :nav-pages="$pages->listed()"/>

            @isset($featured)
                {{ $featured }}
            @elseif($featuredImage)
                <x-featured-image :image="$featuredImage"/>
            @endisset
        </header>
    @endisset

    @isset($main)
        {{ $main }}
    @else
        <main id="content" class="{{ $widthClasses[$mainWidth] ?? $widthClasses['md'] }} mt-8">
            @isset($pageTitle)
                {{ $pageTitle }}
            @else
                <div class="mb-8">
                    <h1 class="text-4xl sm:text-5xl md:text-6xl sm:leading-tight md:leading-tight">{{ $title }}</h1>
                    @if($page?->subheading()->isNotEmpty())
                        <div class="mt-8 text-2xl">{{ $page->subheading() }}</div>
                    @endif
                </div>
            @endisset

            @if($slot->isNotEmpty())
                {{ $slot }}
            @else
                <x-page.blocks :page="$page"/>
            @endif
        </main>
    @endisset

    @isset($footer)
        {{ $footer }}
    @else
        @if($pageNav)
            <div class="max-w-(--breakpoint-xl) mx-auto">
                <x-page.nav :prev="$prev" :next="$next"/>
            </div>
        @endif

        <x-layouts.footer :site="$site" :page="$page"/>
    @endisset

    @stack('scripts')

        <?= vite()->js('resources/js/app.js') ?>
    </body>
@endisset
</html>
