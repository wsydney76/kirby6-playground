@props(['src', 'alt' => '', 'ratio' => 'auto'])

@if(preg_match('~^([1-9][0-9]*)/([1-9][0-9]*)$~', $ratio, $dimensions))
    <div class="not-prose w-full h-0 relative overflow-hidden" style="padding-bottom: {{ $dimensions[2] / $dimensions[1] * 100 }}%;">
        <img class="absolute top-0 left-0 w-full h-full object-cover" src="{{ $src }}" alt="{{ $alt }}">
    </div>
@else
    <img src="{{ $src }}" alt="{{ $alt }}">
@endif
