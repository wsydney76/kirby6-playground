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
        'md' => 'mx-auto max-w-(--breakpoint-md)',
        'xl' => 'mx-auto max-w-(--breakpoint-xl)',
    ];
@endphp

<!DOCTYPE html>
<html {{ $attributes->merge(['lang' => 'en', 'dir' => 'ltr', 'style' => 'overflow-y: scroll;']) }}>
    <x-layouts.head :title="$title" :site-title="$site->title()" />

    @isset($body)
        {{ $body }}
    @else
        <body class="w-full overflow-x-hidden bg-slate-50 px-4 text-slate-900">
            @isset($header)
                {{ $header }}
            @else
                <a href="#content" class="sr-only focus:not-sr-only">Jump to content</a>

                <header class="mx-auto mb-8 max-w-(--breakpoint-xl)">
                    <x-layouts.nav :site="$site" :nav-pages="$pages->listed()" />

                    @isset($featured)
                        {{ $featured }}
                    @elseif ($featuredImage)
                        <x-featured-image :image="$featuredImage" />
                    @endisset
                </header>
            @endisset

            @isset($main)
                {{ $main }}
            @else
                <main
                    id="content"
                    class="{{ $widthClasses[$mainWidth] ?? $widthClasses['md'] }} mt-8"
                >
                    @isset($pageTitle)
                        {{ $pageTitle }}
                    @else
                        <div class="mb-8">
                            <h1
                                class="text-4xl sm:text-5xl sm:leading-tight md:text-6xl md:leading-tight"
                            >
                                {{ $title }}
                            </h1>
                            @if ($page?->subheading()->isNotEmpty())
                                <div class="mt-8 text-2xl">{{ $page->subheading() }}</div>
                            @endif
                        </div>
                    @endisset

                    @if ($slot->isNotEmpty())
                        {{ $slot }}
                    @else
                        <x-page.blocks :page="$page" />
                    @endif
                </main>
            @endisset

            @isset($footer)
                {{ $footer }}
            @else
                @if ($pageNav)
                    <div class="mx-auto max-w-(--breakpoint-xl)">
                        <x-page.nav :prev="$prev" :next="$next" />
                    </div>
                @endif

                <x-layouts.footer :site="$site" :page="$page" />
            @endisset

            @stack('scripts')

            <?= vite()->js('resources/js/app.js') ?>
        </body>
    @endisset
</html>
