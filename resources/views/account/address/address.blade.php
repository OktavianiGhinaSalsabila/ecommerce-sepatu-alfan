@extends('layouts.base')

@section('content')

@include('layouts.shared.navbar')

@include('layouts.shared.mobile-nav')

{{-- @include('layouts.shared.page-title' ,['subtitle' => 'Pages', 'title' => 'My Address']) --}}

<section class="lg:py-12 mt-20">
    <div class="container">
        <div class="grid lg:grid-cols-5 gap-6">
            @include('layouts.shared.account-menu')

            <div class="lg:col-span-4">
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-xl font-medium text-default-800">My Addresses</h1>
                    <button type="button" data-hs-overlay="#hs-add-address-modal" class="inline-flex items-center justify-center rounded-lg bg-primary px-6 py-2.5 text-center text-sm font-medium text-white shadow-sm transition-all duration-200 hover:bg-primary-600">
                        <i class="ti ti-plus text-lg me-2"></i> Add New Address
                    </button>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    @forelse($addresses as $address)
                        <div class="border border-default-200 rounded-lg relative {{ $address->is_primary ? 'border-primary bg-primary/5' : '' }}">
                            @if($address->is_primary)
                                <div class="absolute top-0 right-0 bg-primary text-white text-xs px-2 py-1 rounded-bl-lg rounded-tr-lg">
                                    Primary
                                </div>
                            @endif
                            <div class="px-4 py-4">
                                <h1 class="text-lg font-medium text-default-800 mb-4">{{ $address->label }}</h1>
                                <h6 class="text-lg font-medium text-default-800 mb-2">{{ $address->recipient_name }}</h6>
                                <p class="text-base mb-1">{{ $address->address_line }}</p>
                                <p class="text-base mb-6">{{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}</p>
                                <p class="text-base text-default-800 mb-1">{{ $address->recipient_phone }}</p>

                                <div class="flex gap-3 mt-4">
                                    <button type="button" data-hs-overlay="#hs-edit-address-modal-{{ $address->id }}" class="inline-flex items-center justify-center rounded-lg bg-default-100 px-4 py-2 text-center text-sm font-medium text-default-800 shadow-sm transition-all duration-200 hover:bg-default-200">Edit</button>

                                    <form action="{{ route('alamat.destroy', $address->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-red-500/10 px-4 py-2 text-center text-sm font-medium text-red-500 shadow-sm transition-all duration-200 hover:bg-red-500 hover:text-white">Delete</button>
                                    </form>

                                    @if(!$address->is_primary)
                                        <form action="{{ route('alamat.primary', $address->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-primary/10 px-4 py-2 text-center text-sm font-medium text-primary shadow-sm transition-all duration-200 hover:bg-primary hover:text-white">Set Primary</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @include('account.address.modal-edit') 
                    @empty
                        <div class="col-span-2 text-center py-10">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-default-100 mb-4">
                                <i class="ti ti-map-pin-off text-2xl text-default-400"></i>
                            </div>
                            <h3 class="text-lg font-medium text-default-800">No Addresses Found</h3>
                            <p class="text-default-600 mt-2">You haven't added any addresses yet.</p>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</section>

@include('account.address.modal-create')

@include('layouts.shared.footer')

@endsection
