@props(['blocks'])

@php
    $classes = ['h2' => 'font-semibold', 'h3' => 'ps-8'];
@endphp

<nav class="bg-white p-4 border border-slate-300 shadow-md not-prose rounded-sm">
    <div class="font-semibold text-xl">{{ t('Table of Contents', 'Table of Contents') }}</div>
    <ul class="mt-4 text-base space-y-1">
        @foreach($blocks as $headingBlock)
            @continue($headingBlock->type() !== 'heading')
            @php
                $text = $headingBlock->text()->toString();
            @endphp
            <li>
                <a class="{{ $classes[$headingBlock->level()->toString()] ?? '' }} hover:underline"
                   href="#{{ \Kirby\Toolkit\Str::kebab($text) }}">{{ strip_tags($text) }}</a>
            </li>
        @endforeach
    </ul>
</nav>
