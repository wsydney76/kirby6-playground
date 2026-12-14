@props(['page' => null])

@if ($page?->bodyContent()->isNotEmpty())
    <x-blocks :blocks="$page->bodyContent()->toBlocks()->values()" :attributes="$attributes" />
@endif
