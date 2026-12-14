@props([
    'data',
])
<x-audio :track="$data['block']->content()->get('audio')->toObject()" :attributes="$attributes" />
