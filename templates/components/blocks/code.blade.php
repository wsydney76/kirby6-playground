@props(['data'])

@php
    $block = $data['block'];
@endphp

<pre><code>{{ $block->code() }}</code></pre>
