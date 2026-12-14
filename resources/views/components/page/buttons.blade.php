@props([
    'items',
    'prefix' => '',
])

@if ($items)
    <div {{ $attributes->class(['my-8 flex space-x-3 rtl:space-x-reverse']) }}>
        @foreach ($items as $item)
            <x-button
                :url="$item->url()"
                :caption="$prefix ? $prefix . ': ' . $item->title() : $item->title()"
            />
        @endforeach
    </div>
@endif
