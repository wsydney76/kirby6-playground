@props([
    'items',
    'heading' => null,
])

@if ($items)
    <section {{ $attributes->class(['prose mt-8 prose-slate']) }}>
        @if ($heading !== null)
            <h2>{{ $heading }}</h2>
        @endif

        <ul>
            @foreach ($items as $item)
                <li><a href="{{ $item->url() }}">{{ $item->title() }}</a></li>
            @endforeach
        </ul>
    </section>
@endif
