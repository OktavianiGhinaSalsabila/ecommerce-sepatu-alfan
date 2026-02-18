@extends('layouts.base')

@section('content')

    @include('layouts.shared.navbar')

    @include('layouts.shared.mobile-nav')

    <section class="lg:py-10 mt-20">
        <div class="container">
            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="grid xl:grid-cols-3 gap-10">
                    <div class="xl:col-span-2">
                        <div class="border border-default-200 p-6 rounded-2xl mb-6">
                            <h3 class="text-lg font-semibold mb-4">Shipping Address</h3>

                            @if($addresses->isEmpty())
                                <div class="p-4 bg-yellow-50 text-yellow-700 rounded-lg mb-4">
                                    You don't have any saved addresses. <a href="{{ route('alamat') }}"
                                        class="underline font-bold">Add a new address</a>.
                                </div>
                            @else
                                <div class="grid gap-4">
                                    @foreach($addresses as $address)
                                        <label
                                            class="flex items-start p-4 border border-default-200 rounded-lg cursor-pointer hover:bg-default-50 transition-colors">
                                            <input type="radio" name="address_id" value="{{ $address->id }}"
                                                class="mt-1 mr-3 text-primary focus:ring-primary border-gray-300" {{ $address->is_primary ? 'checked' : '' }}>
                                            <div class="ml-5">
                                                <span class="block text-sm font-medium text-default-900">{{ $address->label }}
                                                    ({{ $address->recipient_name }})</span>
                                                <span class="block text-sm text-default-500">{{ $address->address_line }}</span>
                                                <span class="block text-sm text-default-500">{{ $address->city }},
                                                    {{ $address->province }} {{ $address->postal_code }}</span>
                                                <span class="block text-sm text-default-500">Phone:
                                                    {{ $address->recipient_phone }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                <div class="mt-4">
                                    <a href="{{ route('alamat') }}"
                                        class="text-primary text-sm font-medium hover:underline">Manage Addresses</a>
                                </div>
                            @endif
                        </div>

                        <div class="border border-default-200 p-6 rounded-2xl">
                            <h3 class="text-lg font-semibold mb-4">Order Notes (Optional)</h3>
                        <textarea name="notes" rows="3" class="block w-full rounded-md bg-default-50 border-default-200 text-sm focus:border-primary focus:ring-primary dark:border-default-200 dark:bg-default-50 dark:text-default-700" placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                        </div>
                    </div>

                    <div class="xl:col-span-1">
                        <div class="border border-default-200 p-6 rounded-2xl sticky top-24">
                            <h3 class="text-lg font-semibold mb-4">Order Summary</h3>

                            <div class="space-y-4 mb-6">
                                @foreach($cart as $item)
                                    <div class="flex gap-4">
                                        <div class="w-16 h-16 bg-default-100 rounded-lg overflow-hidden flex-shrink-0">
                                            <img src="{{ $item->productVariant->variantImage->first() ? asset('storage/' . $item->productVariant->variantImage->first()->image_path) : asset('images/no-image.png') }}"
                                                alt="" class="w-full h-full object-cover">
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="text-sm font-medium text-default-900 line-clamp-2">
                                                {{ $item->productVariant->product->name }}</h4>
                                            <p class="text-xs text-default-500">{{ $item->productVariant->color_name }} - Size
                                                {{ $item->productVariant->size_number }}</p>
                                            <div class="flex justify-between items-center mt-1">
                                                <span class="text-sm text-default-500">Qty: {{ $item->quantity }}</span>
                                                <div class="text-right">
                                                    @if($item->productVariant->activePromotionItem)
                                                        <span class="block text-xs text-default-400 line-through">Rp
                                                            {{ number_format($item->productVariant->selling_price * $item->quantity, 0, ',', '.') }}</span>
                                                        <span class="block text-sm font-bold text-red-600">Rp
                                                            {{ number_format($item->productVariant->activePromotionItem->discount_price * $item->quantity, 0, ',', '.') }}</span>
                                                        <span
                                                            class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-600">
                                                            <i class="ti ti-ticket text-[10px]"></i> {{ $item->productVariant->activePromotionItem->promotion->name}}
                                                        </span>
                                                    @else
                                                        <span class="text-sm font-medium text-default-900">Rp
                                                            {{ number_format($item->productVariant->selling_price * $item->quantity, 0, ',', '.') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="border-t border-default-200 pt-4 space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-default-500">Subtotal</span>
                                    <span class="font-medium text-default-900">Rp
                                        {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-default-500">Shipping</span>
                                    <span class="font-medium text-default-900">Free</span>
                                </div>
                                <div
                                    class="flex justify-between text-base font-semibold pt-2 border-t border-default-200 mt-2">
                                    <span class="text-default-900">Total</span>
                                    <span class="text-primary">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full mt-6 bg-primary text-white py-3 px-4 rounded-lg font-medium hover:bg-primary-600 transition-colors"
                                {{ $addresses->isEmpty() ? 'disabled' : '' }}>
                                Place Order
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    @include('layouts.shared.footer')

@endsection