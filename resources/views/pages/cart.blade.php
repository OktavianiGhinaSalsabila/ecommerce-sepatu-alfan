@extends('layouts.base')

@section('content')
    @include('layouts.shared.navbar')

    @include('layouts.shared.mobile-nav')

    {{-- @include('layouts.shared.page-title' ,['subtitle' => 'Pages', 'title' => 'Cart']) --}}

    <section class="lg:py-10 mt-20">
        <div class="container">
            <div class="flex items-center justify-center">
                <h4 class="text-2xl font-semibold text-default-800">Keranjang Belanja</h4>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="grid lg:grid-cols-12 gap-6">
                <div class="col-span-12">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-semibold text-default-800">
                            {{ $cart->isEmpty() ? 'Keranjang Kosong' : $item . ' Item' }}</h3>
                        <!--                        <h3 class="text-xl font-medium text-default-800">Total: $650</h3>-->
                    </div><!-- end flex -->
                    <div class="flex flex-col gap-6">

                        @if ($cart->isEmpty())
                            <div class="text-center py-12">
                                <div class="mb-4">
                                    <i class="ti ti-shopping-cart text-6xl text-default-300"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-default-800 mb-2">Keranjang Kosong</h3>
                                <p class="text-default-600 mb-6">Belum ada produk di keranjang belanja Anda.</p>
                                <a href="{{ route('produk') }}"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-primary-600 transition-colors">
                                    <i class="ti ti-shopping-bag"></i>
                                    Mulai Belanja
                                </a>
                            </div>
                        @else
                            @foreach ($cart as $item)
                                <div class="border border-default-200 rounded-lg hover:border-primary duration-500">
                                    <div class="p-6">
                                        <div class="flex flex-col md:flex-row gap-4">
                                            <div class="flex-shrink">
                                                <a href="{{ route('products.details', $item->productVariant->id) }}">
                                                    <img alt="" class="h-40 w-40"
                                                        src="{{ $item->productVariant->variantImage->first() ? asset('storage/' . $item->productVariant->variantImage->first()->image_path) : asset('images/no-image.png') }}">
                                                </a>
                                            </div><!-- end flex-shrink -->
                                            <div class="flex-grow flex">
                                                <div class="flex-grow flex flex-col">
                                                    <div class="shrink mb-2">

                                                        <p class="text-primary uppercase text-xs font-medium mb-0.5">
                                                            {{ $item->productVariant->product->kategoriProduk->nama_kategori }}
                                                        </p>
                                                         <a href="{{ route('products.details', $item->productVariant->id) }}">
                                                        <h4 class="text-default-800 text-xl font-semibold">
                                                            {{ $item->productVariant->product->name }}</h4>
                                                         </a>
                                                         <p class="text-sm text-default-600 mt-1">
                                                            Ukuran: {{ $item->productVariant->size_number }} | Warna: {{ $item->productVariant->color_name }}
                                                         </p>
                                                    </div>

                                                    <div class="mt-auto mb-3">
                                                        @if($item->productVariant->activePromotionItem)
                                                            <div class="flex flex-col">
                                                                <span class="text-sm text-default-400 line-through">
                                                                    Rp {{ number_format($item->productVariant->selling_price, 0, ',', '.') }}
                                                                </span>
                                                                <h5 class="text-lg font-bold text-red-600">
                                                                    Rp {{ number_format($item->productVariant->activePromotionItem->discount_price, 0, ',', '.') }}
                                                                </h5>
                                                                <span class="inline-flex w-fit items-center gap-1 px-2 py-0.5 mt-1 rounded text-xs font-bold bg-red-100 text-red-600">
                                                                    {{ $item->productVariant->activePromotionItem->promotion->name }}
                                                                </span>
                                                            </div>
                                                        @else
                                                            <h5 class="text-lg font-medium text-default-800">
                                                                Rp {{ number_format($item->productVariant->selling_price, 0, ',', '.') }}
                                                            </h5>
                                                        @endif
                                                    </div>

                                                    <div class="grow flex items-center gap-4">
                                                        <div class="flex gap-1.5">
                                                            @php
                                                                $avgRating = $item->productVariant->product->ulasan_approved_avg_rating ?? 0;
                                                                $reviewCount = $item->productVariant->product->ulasan_approved_count ?? 0;
                                                            @endphp
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <i class="ti ti-star-filled {{ $i <= round($avgRating) ? 'text-yellow-400' : 'text-default-300' }}"></i>
                                                            @endfor
                                                        </div>
                                                        <h6 class="text-xs font-medium text-default-900">{{ number_format($avgRating, 1) }} ({{ $reviewCount }} Ulasan)</h6>
                                                    </div><!-- end ratings -->

                                                    <div class="shrink flex items-center gap-2">
                                                        <div class="relative z-10 inline-flex justify-between border border-default-200 p-1 rounded-full">
                                                            <form action="{{ route('cart.decrement', $item->product_variant_id) }}" method="POST" class="inline">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center hover:bg-default-300 transition-colors"
                                                                    {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                                                    <i class="ti ti-minus"></i>
                                                                </button>
                                                            </form>
                                                            <span class="w-8 text-sm text-center text-default-800 inline-flex items-center justify-center">
                                                                {{ $item->quantity }}
                                                            </span>
                                                            <form action="{{ route('cart.increment', $item->product_variant_id) }}" method="POST" class="inline">
                                                                @csrf
                                                                <button type="submit"
                                                                    class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center hover:bg-default-300 transition-colors">
                                                                    <i class="ti ti-plus"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                        <form action="{{ route('deleteCart', $item->product_variant_id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('delete')
                                                            <button type="submit"
                                                                class="h-10 w-10 inline-flex items-center justify-center bg-transparent transition-all cursor-pointer rounded-full hover:bg-red-500/20">
                                                                <i class="h-5 w-5 stroke-red-500" data-lucide="trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>

                                                <div class="text-end flex flex-col justify-between">

                                                    {{-- <i class="h-6 w-6 ms-auto text-default-800 hover:fill-red-500 hover:stroke-red-500"
                                                data-lucide="heart"></i> --}}
                                                    <div class="mt-auto">
                                                        @php
                                                            $price = $item->productVariant->activePromotionItem 
                                                                ? $item->productVariant->activePromotionItem->discount_price 
                                                                : $item->productVariant->selling_price;
                                                            $subtotal = $price * $item->quantity;
                                                        @endphp
                                                        <h5 class="text-lg font-medium text-default-800">Rp
                                                            {{ number_format($subtotal, 0, ',', '.') }}</h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!-- end flex -->
                                    </div><!-- end p-6 -->
                                </div><!-- end card -->
                            @endforeach

                            <div class="flex justify-end gap-2">
                                <a class="rounded-md border border-primary px-6 py-2.5 text-center text-sm font-medium text-primary shadow-sm transition-all hover:text-white hover:bg-primary"
                                    href="{{ route('produk') }}">Go
                                    To Back</a>
                                <a class="rounded-md border border-primary bg-primary px-6 py-2.5 text-center text-sm font-medium text-white shadow-sm transition-all duration-200 hover:bg-primary-600 hover:border-primary-600"
                                    href="{{ route('checkout') }}">Checkout</a>
                            </div>
                        @endif
                    </div><!-- end flex -->
                </div><!-- end grid-col -->

                {{-- <div class="lg:col-span-4">
                <h3 class="text-lg text-default-700 font-semibold mb-4">Checkout Details</h3>
                <div class="border border-default-200 rounded-lg">
                    <div class="divide-y divide-default-200">
                        <div class="flex items-center justify-between p-4">
                            <p class="text-base text-default-600">Total :</p>
                            <h5 class="text-lg font-medium text-default-800">$750.00</h5>
                        </div>
                        <div class="flex items-center justify-between p-4">
                            <p class="text-base text-default-600">Total Discount :</p>
                            <h5 class="text-lg font-medium text-default-800">$24.00</h5>
                        </div>
                        <div class="flex items-center justify-between p-4">
                            <p class="text-base text-default-600">Estimated GST/CST :</p>
                            <h5 class="text-lg font-medium text-default-800">$56.00</h5>
                        </div>
                        <div class="flex items-center justify-between p-4">
                            <p class="text-base font-medium text-default-600">Coupon Discount :</p>
                            <button class="text-sm font-medium text-white bg-primary px-3 py-1 rounded ">Apply</button>
                        </div>
                        <div class="p-4">
                            <div class="flex items-center justify-between">
                                <p class="text-base text-default-600">Delivery :</p>

                                <p class="inline-block text-sm text-default-600">*Free shipping over $150</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between p-4">
                            <p class="text-base font-medium text-default-800">Order Total :</p>
                            <h5 class="text-lg font-semibold text-default-800">$605.00</h5>
                        </div>
                        <div class="p-4">
                            <a class="flex items-center justify-center w-full px-6 py-2.5 rounded-md text-base bg-primary text-white transition-all font-medium hover:bg-primary-600"
                                href="{{ url('second', ['pages', 'checkout']) }}">Continue to Checkout</a>
                        </div>
                    </div>
                </div>
            </div><!-- end grid-col --> --}}
            </div><!-- end grid -->
        </div><!--  end container -->
    </section>

    @include('layouts.shared.footer')
@endsection
