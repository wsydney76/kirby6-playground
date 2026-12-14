@props([
    'site',
    'navPages',
])

<nav {{ $attributes->class(['my-4 md:flex md:items-center md:justify-between']) }}>
    <div>
        <a class="text-3xl font-bold" href="/">{{ $site->siteName() }}</a>
    </div>
    <x-nav.desktop
        :nav-pages="$navPages"
        class="hidden flex-wrap space-x-4 md:flex rtl:space-x-reverse"
    />
    <div class="md:hidden">
        <x-nav.mobile :nav-pages="$navPages" :site-title="$site->title()" />
    </div>
</nav>
