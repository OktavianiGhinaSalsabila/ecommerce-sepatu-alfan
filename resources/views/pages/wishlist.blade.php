@extends('layouts.base')

@section('content')

@include('layouts.shared.navbar')

@include('layouts.shared.mobile-nav')

{{-- @include('layouts.shared.page-title' ,['subtitle' => 'Pages', 'title' => 'Wishlist']) --}}

<section class="lg:py-10 mt-20">
    <div class="container">
        <div class="overflow-x-auto">
            <div class="min-w-full inline-block align-middle">
                <div class="overflow-hidden border border-default-200 rounded-lg">
                    <table class="min-w-full divide-y divide-default-200 ">
                        <thead class="bg-default-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-start text-sm font-semibold text-default-800 uppercase w-[100px]">Product</th>
                                <th scope="col" class="px-6 py-3 text-start sr-only min-w-[12rem]">Product</th>
                                <th scope="col" class="px-6 py-3 text-start text-sm font-semibold text-default-800 uppercase">Ratings</th>
                                <th scope="col" class="px-6 py-3 text-start text-sm font-semibold text-default-800 uppercase">Price</th>
                                <th scope="col" class="px-6 py-3 text-start text-sm font-semibold text-default-800 uppercase min-w-[10rem]">Stock Status</th>
                                <th scope="col" class="px-6 py-3 text-start text-sm font-semibold text-default-800 uppercase w-[15rem]">Action</th>
                            </tr><!--  end tr -->
                        </thead><!--  end t-head -->
                        <tbody class="divide-y divide-default-200">
                            @forelse ($wishlists as $wishlist)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-default-800">
                                    <img src="{{ $wishlist->productVariant->variantImage->first() ? asset('storage/' . $wishlist->productVariant->variantImage->first()->image_path) : asset('images/no-image.png') }}" alt="" class="h-22 w-22">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-default-800">{{ $wishlist->productVariant->product->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        @php
                                            $product = $wishlist->productVariant->product;
                                            $avg = $product->averageRating();
                                            $count = $product->totalReviews();
                                            $rounded = round($avg * 2) / 2;
                                        @endphp
                                        <div class="flex items-center gap-2">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if($i <= floor($rounded))
                                                    <i class="ti ti-star-filled text-amber-400"></i>
                                                @elseif($rounded == $i - 0.5)
                                                    <i class="ti ti-star-half-filled text-amber-400"></i>
                                                @else
                                                    <i class="ti ti-star-filled text-default-300"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <p class="text-default-800 mt-0.5">({{ $count > 0 ? number_format($avg, 1) : 'No reviews' }}@if($count > 0) — {{ $count }}@endif)</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-default-800">Rp {{ number_format($wishlist->productVariant->selling_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-md text-xs font-medium bg-primary/20 text-primary">{{ $wishlist->productVariant->quantity > 0 ? 'In Stock' : 'Out of Stock' }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                                    <div class="flex items-center gap-2">
                                        @if($wishlist->productVariant->quantity > 0)
                                        <form action="{{ route('addtocart', $wishlist->productVariant->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-6 py-2.5 rounded-md text-base bg-primary text-white transition-all hover:bg-primary-600">Add to Cart</button>
                                        </form>
                                        @else
                                        <button class="px-6 py-2.5 rounded-md text-base bg-primary text-white transition-all disabled:opacity-60 disabled:pointer-events-none">Add to Cart</button>
                                        @endif
                                        <form action="{{ route('wishlist.remove', $wishlist->productVariant->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center h-11 w-11 rounded-md bg-red-500/20 text-red-500 transition-all hover:bg-red-500 hover:text-white">
                                                <i data-lucide="trash-2" class="h-5 w-5"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr><!--  end tr -->
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="mb-4">
                                        <i class="ti ti-heart text-6xl text-default-300"></i>
                                    </div>
                                    <h3 class="text-xl font-semibold text-default-800 mb-2">Wishlist Kosong</h3>
                                    <p class="text-default-600 mb-6">Belum ada produk favorit Anda.</p>
                                    <a href="{{ route('produk') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-primary text-white rounded-lg hover:bg-primary-600 transition-colors">
                                        <i class="ti ti-shopping-bag"></i>
                                        Mulai Belanja
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody><!--  end t-body -->
                    </table><!--  end table -->
                </div><!--  end overflow-hidden -->
            </div>
        </div><!-- end overflow -->
    </div><!--  end container -->
</section>

@include('layouts.shared.footer')

@endsection
