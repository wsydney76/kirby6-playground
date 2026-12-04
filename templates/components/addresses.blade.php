@props(['addresses'])

@if($addresses)
    <h2 class="mt-8 font-semibold text-2xl">{{ t('Addresses', 'Addresses') }}</h2>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @foreach($addresses as $address)
            <div>
                <x-box>
                    @if($address->label()->isNotEmpty())
                        <div class="font-bold text-xl mb-4">{{ $address->label() }}</div>
                    @endif

                    <div>{{ $address->addressLine1() }}</div>
                    <div>{{ $address->addressLine2() }}</div>
                    <div>{{ $address->zip() }} {{ $address->city() }}</div>
                    <div>{{ $address->country() }}</div>

                    <div>
                        <x-contact :contact="$address->contact()->toObject()" :heading="t('Contact', 'Contact')" />
                    </div>
                </x-box>
            </div>
        @endforeach
    </div>
@endif
