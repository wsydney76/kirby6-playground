@props(['navPages', 'siteTitle', 'id' => 'mobile-navbar'])

<ul {{ $attributes->class(['absolute top-0 left-0 z-50 hidden target:flex flex-col flex-nowrap space-y-4 items-center -translate-y-full target:translate-y-0 transition w-full py-6 bg-slate-500 text-white'])
                   ->merge(['id' => $id]) }}>
    <li class="text-xl font-semibold pb-4">{{ $siteTitle }}</li>

    @foreach($navPages as $navPage)
        <li><a href="{{ $navPage->url() }}">{{ $navPage->title() }}</a></li>
    @endforeach

    <li>
        <a class="cursor-pointer absolute top-0 right-5 bg-slate-500" aria-label="Close" href="#">
            <x-icons.close />
        </a>
    </li>
</ul>

<a class="md:hidden cursor-pointer absolute top-5 right-5" aria-label="Open" href="#{{ $id }}">
    <x-icons.menu />
</a>
