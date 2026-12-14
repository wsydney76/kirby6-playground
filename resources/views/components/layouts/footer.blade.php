@props([
    'site',
    'page' => null,
])

<footer
    {{ $attributes->class(['mx-auto mt-12 flex max-w-(--breakpoint-xl) justify-between border-t border-slate-400 py-4']) }}
>
    <div>&copy; {{ date('Y') }} {{ $site->copyright() }}</div>
    @if ($page)
        <div>
            <a class="text-sm text-slate-600" href="{{ $page->panel()->url() }}">Edit</a>
        </div>
    @endif
</footer>
