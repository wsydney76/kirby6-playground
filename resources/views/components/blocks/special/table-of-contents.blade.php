@props([
    'blocks',
])

@php
    $classes = ['h2' => 'font-semibold', 'h3' => 'ps-8'];
@endphp

<nav
    {{ $attributes->class(['not-prose rounded-sm border border-slate-300 bg-white p-4 shadow-md']) }}
>
    <div class="text-xl font-semibold">Table of Contents</div>
    <ul class="mt-4 space-y-1 text-base">
        @foreach ($blocks as $headingBlock)
            @continue($headingBlock->type() !== 'heading')
            @php
                $text = $headingBlock->text()->toString();
            @endphp

            <li>
                <a
                    class="{{ $classes[$headingBlock->level()->toString()] ?? '' }} hover:underline"
                    href="#{{ \Kirby\Toolkit\Str::kebab($text) }}"
                >
                    {{ strip_tags($text) }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>
