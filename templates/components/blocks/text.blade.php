@props(['data'])

@php
    $block = $data['block'];
@endphp

@if($attributes->isNotEmpty())
    <div {{ $attributes }}>
        @endif
        {!!   markdown($block->text()) !!}
        @if($attributes->isNotEmpty())
    </div>
@endif
