@props(['prev' => null, 'next' => null])

<nav {{ $attributes->class(['mt-24 flex justify-between space-x-4 rtl:space-x-reverse']) }}>
    <div>
        @if ($next)
            &lt;
            <a href="{{ $next->url() }}">
                {{ \Kirby\Toolkit\Str::short($next->title()->value(), 35, '…') }}
            </a>
        @endif
    </div>
    <div class="text-right">
        @if ($prev)
            <a href="{{ $prev->url() }}">
                {{ \Kirby\Toolkit\Str::short($prev->title()->value(), 35, '…') }}
            </a>
            &gt;
        @endif
    </div>
</nav>
