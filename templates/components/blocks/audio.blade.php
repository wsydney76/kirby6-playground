@props(['data'])
@dump($data['block']->content()->get('audio')->toObject())
<x-audio :track="$data['block']->content()->get('audio')->toObject()" :attributes="$attributes" />
