@props([
    'data',
])

@php
    $block = $data['block'];
@endphp

<pre {{ $attributes }}><code>{{ $block->code() }}</code></pre>
