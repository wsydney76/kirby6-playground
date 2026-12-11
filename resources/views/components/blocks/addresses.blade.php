@props(['data'])

@php
    $block = $data['block'];
@endphp

<div {{ $attributes->class(['grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8']) }}>
    @foreach($block->addresses()->toStructure() as $address)
        <div>
            <div class="font-bold text-xl">{{ $address->label() }}</div>
            <div>
                {{ $address->addressLine1() }}<br>
                {{ $address->zip() }} {{ $address->city() }}, {{ $address->country() }}
            </div>

            @if($address->contact()->isNotEmpty())
                <div class="mt-4">
                    <x-contact heading="Contact" :contact="$address->contact()->toObject()" />
                </div>
            @endif
        </div>
    @endforeach
</div>
