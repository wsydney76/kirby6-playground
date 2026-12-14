@props([
    'addresses',
])

@if ($addresses)
    <h2 class="mt-8 text-2xl font-semibold">Addresses</h2>

    <div {{ $attributes->class(['grid grid-cols-1 gap-8 lg:grid-cols-3']) }}>
        @foreach ($addresses as $address)
            <div>
                <x-box>
                    @if ($address->label()->isNotEmpty())
                        <div class="mb-4 text-xl font-bold">{{ $address->label() }}</div>
                    @endif

                    <div>{{ $address->addressLine1() }}</div>
                    <div>{{ $address->addressLine2() }}</div>
                    <div>{{ $address->zip() }} {{ $address->city() }}</div>
                    <div>{{ $address->country() }}</div>

                    <div>
                        <x-contact :contact="$address->contact()->toObject()" heading="Contact" />
                    </div>
                </x-box>
            </div>
        @endforeach
    </div>
@endif
