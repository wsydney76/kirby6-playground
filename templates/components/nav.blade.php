@props(['site', 'navPages'])

<nav {{ $attributes->class(['my-4 md:flex md:justify-between md:items-center']) }}>
    <div>
        <a class="font-bold text-3xl" href="/">{{ $site->siteName() }}</a>
    </div>
    <x-nav-desktop :nav-pages="$navPages" class="hidden md:flex flex-wrap space-x-4 rtl:space-x-reverse" />
    <div class="md:hidden">
        <x-nav-mobile :nav-pages="$navPages" :site-title="$site->title()" />
    </div>
</nav>
