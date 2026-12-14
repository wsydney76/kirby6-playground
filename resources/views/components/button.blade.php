@props([
    'caption',
    'type' => 'link',
    'url' => null,
    'target' => null,
])

@if ($type === 'link')
    <a
        {{ $attributes->class(['block no-underline font-normal bg-white border border-slate-300 hover:bg-slate-200 transition-colors shadow-md px-3 py-1.5 rounded-sm'])->merge(['href' => $url, 'target' => $target]) }}
    >
        {{ $caption }}
    </a>
@elseif ($type === 'submit')
    <button
        {{ $attributes->class(['block bg-slate-700 text-white border border-slate-300 hover:bg-slate-900 transition-colors shadow-md px-3 py-1.5 rounded-sm'])->merge(['type' => 'submit']) }}
    >
        {{ $caption }}
    </button>
@endif
