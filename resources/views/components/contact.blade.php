@props([
    'contact',
    'heading' => null,
])

@if ($contact->toArray() !== [])
    @php
        $image = $contact->photo()->toFile();
    @endphp

    <section {{ $attributes->class(['not-prose space-y-2']) }}>
        @if ($heading !== null)
            <h3 class="mt-4 mb-2 text-xl font-semibold">{{ $heading }}</h3>
        @endif

        <div class="flex items-center">
            @if ($image)
                <div>
                    <x-img
                        :image="$image"
                        :transform="['width' => 50, 'height' => 50]"
                        class="mr-4 rounded-full"
                    />
                </div>
            @endif

            @if ($contact->name()->isNotEmpty())
                <div class="font-semibold">{{ $contact->name() }}</div>
            @endif
        </div>

        @if ($contact->email()->isNotEmpty())
            <div>{!! \Kirby\Toolkit\Html::email($contact->email()->value()) !!}</div>
        @endif

        @if ($contact->phone()->isNotEmpty())
            <div>{!! \Kirby\Toolkit\Html::tel($contact->phone()->value()) !!}</div>
        @endif
    </section>
@endif
