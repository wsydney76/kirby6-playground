@props(['site', 'page' => null])

<footer {{ $attributes->class(['max-w-(--breakpoint-xl) mx-auto mt-12 border-t border-slate-400 py-4 flex justify-between']) }}>
    <div>&copy; {{ date('Y') }} {{ $site->copyright() }}</div>
    @if($page)
        <div>
            <a class="text-sm text-slate-600" href="{{ $page->panel()->url() }}">Edit</a>
        </div>
    @endif
</footer>
