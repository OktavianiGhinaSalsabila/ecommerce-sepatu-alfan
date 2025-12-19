@extends('layouts.base')

@section('content')

@include('layouts.shared.navbar')

@include('layouts.shared.mobile-nav')

{{-- @include('layouts.shared.page-title' ,['subtitle' => 'Product', 'title' => 'Filter']) --}}

<section class="pb-10 mt-32">
    <div class="container">
        <div class="flex items-center justify-center mb-5">
            <h4 class="text-2xl font-semibold text-default-800">{{ $kategoriBrands->nama_brand }}</h4>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
            @foreach ($produk as $item)
                <div class="border border-default-200 rounded-xl overflow-hidden duration-500 hover:border-primary relative">
                <div class="p-4">
                    <div class="relative">
                        {{-- <div class="absolute top-0 start-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-primary/10 text-primary">Sale</span>
                        </div>
                        <div class="absolute top-0 end-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-red-500/10 text-red-500">Hot</span>
                        </div> --}}
                        <img src="{{ $item->variantImage->first() ? asset('storage/' . $item->variantImage->first()->image_path) : asset('images/no-image.png') }}" class="w-full h-full">
                    </div>
                </div>

                <div class="border-t border-dashed border-default-200 p-4">
                    <div class="mb-4">
                        <a href="{{ route('products.details', $item->id)}}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">{{ ucwords($item->product->name) }} - {{ ucwords($item->color_name) }}</a>
                    </div>

                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="flex items-center gap-2">
                            <span class="h-5 w-5 inline-flex items-center justify-center bg-primary text-white rounded-full"><i class="ti ti-star-filled text-sm"></i></span>
                            <span class="text-sm text-default-950 from-inherit">4.5</span>
                        </span>
{{--
                        <div class="relative z-10 inline-flex justify-between border border-default-200 p-1 rounded-full" data-hs-input-number="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-decrement="">
                                <i class="ti ti-minus"></i>
                            </button>
                            <input type="number" class="w-8 border-0 text-sm text-center text-default-800 focus:ring-0 p-0 bg-transparent" value="1" data-hs-input-number-input="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-increment="">
                                <i class="ti ti-plus"></i>
                            </button>
                        </div> --}}
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-semibold text-primary font-size: var(--text-xs) line-height: var(--text-xs--line-height)">Rp {{ number_format($item->selling_price, 0, ',', '.') }}</h4>
                        @auth
                        <form action="{{ route('addtocart', $item->id) }}" method="post" class="inline">
                            @csrf
                            <button type="submit" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white relative z-10">
                                <i class="ti ti-shopping-bag text-xl me-2"></i>
                                {{-- <span>Add to cart</span> --}}
                            </button>
                        </form>
                        @else
                        <a href="{{ route('login') }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white relative z-10">
                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                        </a>
                        @endauth
                    </div>

                    {{-- <div class="flex items-center justify-between gap-2">
                        <h4 class="font-semibold text-xl text-primary">Rp {{ number_format($item->selling_price, 0, ',', '.') }}</h4>
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white relative z-10">
                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                            <span>Add to cart</span>
                        </a><!-- end btn -->
                    </div> --}}

                </div>
            </div><!-- end card -->
            @endforeach

        </div>

        <div class="pt-10">
            <div class="flex flex-wrap gap-6 items-center justify-end">
                {{ $produk->links('vendor.pagination.simple-tailwind') }}
            </div><!-- end flex -->
        </div><!-- end pt-10 -->
    </div><!-- end container -->
</section><!-- end products -->

@include('layouts.shared.footer')

@endsection

@section('script')
<script>
    function submitFilter() {
        document.getElementById('filterForm').submit();
    }
</script>
@vite(['resources/js/product-categories.js'])
@endsection
