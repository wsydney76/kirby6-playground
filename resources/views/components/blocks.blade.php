@props(['blocks'])

@if($blocks)
    <div {{ $attributes->class(['my-8 prose prose-lg prose-slate max-w-none hyphens-auto']) }}>
        @foreach($blocks as $block)
            <div>
                <x-content-block :data="compact('block', 'blocks')" />
            </div>
        @endforeach
    </div>
@endif
