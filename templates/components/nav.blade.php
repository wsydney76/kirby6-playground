@props(['site', 'navPages'])

<nav class="my-4 md:flex md:justify-between md:items-center">
    <div>
        <a class="font-bold text-3xl" href="/">{{ $site->siteName() }}</a>
    </div>
    <div class="hidden md:flex flex-wrap space-x-4 rtl:space-x-reverse">
        <x-nav-desktop :nav-pages="$navPages" />
    </div>
    <div class="md:hidden">
        <x-nav-mobile :nav-pages="$navPages" :site-title="$site->title()" />
    </div>
</nav>
