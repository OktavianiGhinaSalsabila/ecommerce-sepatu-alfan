@extends('layouts.base')

@section('content')
    @include('layouts.shared.navbar')

    @include('layouts.shared.mobile-nav')

    {{-- @include('layouts.shared.page-title' ,['subtitle' => 'Product', 'title' => 'Filter']) --}}

    <section class="py-10 mt-20">
        <div class="container">
            <div class="flex items-center justify-center mb-5">
                <h4 class="text-2xl font-semibold text-default-800">Produk</h4>
            </div>
            <div class="space-y-6">
                <form action="{{ route('produk') }}" method="GET" class="mb-4">
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="relative">
                            <select name="kategori" onchange="this.form.submit()"
                                class="block w-full rounded-md py-2 ps-4 pe-10 text-default-900 text-sm focus:ring-transparent border border-default-200 transition-all duration-300 hover:bg-default-100 dark:bg-default-50">
                                <option value="">Select Category</option>
                                @foreach ($KategoriProduk as $kategori)
                                    <option value="{{ $kategori->id }}"
                                        {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                                {{-- <option>Milk & Dairies</option>
                        <option>Vegetables</option>
                        <option>Baking Items</option>
                        <option>Pet Food</option>
                        <option>Bakery</option> --}}
                            </select>

                            <div class="absolute -inset-y-0 start-auto end-3 flex items-center">
                                <i class="ti ti-chevron-down shrink text-base/none"></i>
                            </div>
                        </div><!-- End Select -->

                        <div class="relative">
                            <select name="brand" onchange="this.form.submit()"
                                class="block w-full rounded-md py-2 ps-4 pe-10 text-default-900 text-sm focus:ring-transparent border border-default-200 transition-all duration-300 hover:bg-default-100 dark:bg-default-50">
                                <option value="">Select Brand</option>
                                @foreach ($Brands as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ request('brand') == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->nama_brand }}
                                    </option>
                                @endforeach
                                {{-- <option>Barda</option>
                        <option>Potatos</option>
                        <option>Brackers</option>
                        <option>Majetos</option>
                        <option>Alex</option> --}}
                            </select>

                            <div class="absolute -inset-y-0 start-auto end-3 flex items-center">
                                <i class="ti ti-chevron-down shrink text-base/none"></i>
                            </div>
                        </div><!-- End Select -->

                        <div class="relative">
                            <select name="gender" onchange="this.form.submit()"
                                class="block w-full rounded-md py-2 ps-4 pe-10 text-default-900 text-sm focus:ring-transparent border border-default-200 transition-all duration-300 hover:bg-default-100 dark:bg-default-50">
                                <option value="">Select Gender</option>
                                <option value="pria" {{ request('gender') == 'pria' ? 'selected' : '' }}>Pria</option>
                                <option value="wanita" {{ request('gender') == 'wanita' ? 'selected' : '' }}>Wanita</option>
                                <option value="unisex" {{ request('gender') == 'unisex' ? 'selected' : '' }}>Unisex</option>
                            </select>

                            <div class="absolute -inset-y-0 start-auto end-3 flex items-center">
                                <i class="ti ti-chevron-down shrink text-base/none"></i>
                            </div>
                        </div><!-- End Select -->
                    </div>
                </form>
                {{-- <div class="relative flex flex-wrap items-center lg:flex-nowrap gap-6 max-w-4xl">
                <div class="flex items-center gap-4 lg:w-1/2 w-full">
                    <span class="font-semibold text-default-900 text-nowrap">Price Range</span>
                    <div id="product-price-range" class="cursor-move w-full"></div>
                </div>
                <div class="lg:w-1/2 inline-flex flex-wrap xl:flex-nowrap gap-2 items-center">
                    <div class="inline-flex items-center justify-center gap-1 border border-default-200 py-2 px-4 rounded-md text-default-800">
                        Min price :
                        <input class="border-none p-0 w-10 bg-transparent focus:ring-0" id="minCost" type="text" value="0">
                    </div><!-- end min-price -->
                    <div class="inline-flex items-center justify-center gap-1 border border-default-200 py-2 px-4 rounded-md text-default-800">
                        Max price :
                        <input class="border-none p-0 w-10 bg-transparent focus:ring-0" id="maxCost" type="text" value="1000">
                    </div><!-- end max-price -->
                </div>
            </div> --}}
            </div>
        </div><!-- end container -->
    </section><!-- end filter -->

    <section class="pb-10">
        <div class="container">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
                @foreach ($Produk as $item)
                    <div
                        class="border border-default-200 rounded-xl overflow-hidden duration-500 hover:border-primary relative">
                        <div class="p-4">
                            <div class="relative">
                                {{-- <div class="absolute top-0 start-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-primary/10 text-primary">Sale</span>
                        </div>
                        <div class="absolute top-0 end-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-red-500/10 text-red-500">Hot</span>
                        </div> --}}
                                <img src="{{ $item->variantImage->first() ? asset('storage/' . $item->variantImage->first()->image_path) : ($item->product->foto_path ? asset('storage/' . $item->product->foto_path) : asset('images/no-image.png')) }}"
                                    class="w-full h-full">
                            </div>
                        </div>

                        <div class="border-t border-dashed border-default-200 p-4">
                            <div class="mb-4">
                                <a href="{{ route('products.details', $item->id) }}"
                                    class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">{{ ucwords($item->product->name) }}
                                    - {{ ucwords($item->color_name) }}</a>
                                <div class="flex flex-col gap-1 mt-2">
                                    @php
                                        // Ambil semua ukuran untuk warna ini
                                        $sizes = $item->product->productVariants
                                            ->where('color_name', $item->color_name)
                                            ->sortBy('size_number');
                                        $totalStock = $sizes->sum('quantity');
                                    @endphp
                                    <span class="text-sm text-default-500">
                                        Ukuran: {{ $sizes->pluck('size_number')->join(', ') }}
                                    </span>
                                    <div class="flex items-center gap-2">
                                        @if($totalStock > 0)
                                            <span class="text-sm text-green-600">Stok Total: {{ $totalStock }}</span>
                                        @else
                                            <span class="text-sm text-red-600">Habis</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                {{-- <span class="flex items-center gap-2">
                                    <span
                                        class="h-5 w-5 inline-flex items-center justify-center bg-primary text-white rounded-full"><i
                                            class="ti ti-star-filled text-sm"></i></span>
                                    <span class="text-sm text-default-950 from-inherit">4.5</span>
                                </span> --}}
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
                                <h4
                                    class="font-semibold text-primary font-size: var(--text-xs) line-height: var(--text-xs--line-height)">
                                    Rp {{ number_format($item->selling_price, 0, ',', '.') }}</h4>
                                    <form action="{{ route('addtocart', $item->id) }}" method="post">
                                        @csrf
                                        <button {{ $totalStock <= 0 ? 'disabled' : '' }}
                                            class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white relative z-10 disabled:opacity-50 disabled:cursor-not-allowed disabled:bg-gray-200 disabled:text-gray-500">
                                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                                            {{-- <span>Add to cart</span> --}}
                                        </button><!-- end btn -->
                                    </div>
                                    </form>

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



                {{-- <div class="border border-default-200 rounded-xl overflow-hidden duration-500 hover:border-primary relative">
                <div class="p-4">
                    <div class="relative">
                        <div class="absolute top-0 end-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-red-500/10 text-red-500">Hot</span>
                        </div>
                        <img src="/images/product/2.png" alt="" class="w-full h-full">
                    </div>
                </div>

                <div class="border-t border-dashed border-default-200 p-4">
                    <div class="mb-4">
                        <a href="{{ url('second', ['products', 'details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">Shale Snacks</a>
                    </div>

                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="flex items-center gap-2">
                            <span class="h-5 w-5 inline-flex items-center justify-center bg-primary text-white rounded-full"><i class="ti ti-star-filled text-sm"></i></span>
                            <span class="text-sm text-default-950 from-inherit">3.9</span>
                        </span>

                        <div class="relative z-10 inline-flex justify-between border border-default-200 p-1 rounded-full" data-hs-input-number="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-decrement="">
                                <i class="ti ti-minus"></i>
                            </button>
                            <input type="number" class="w-8 border-0 text-sm text-center text-default-800 focus:ring-0 p-0 bg-transparent" value="1" data-hs-input-number-input="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-increment="">
                                <i class="ti ti-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-semibold text-xl text-primary">$18</h4>
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white relative z-10">
                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                            <span>Add to cart</span>
                        </a><!-- end btn -->
                    </div>
                </div>
            </div><!-- end card -->

            <div class="border border-default-200 rounded-xl overflow-hidden duration-500 hover:border-primary relative">
                <div class="p-4">
                    <div class="relative">
                        <div class="absolute top-0 start-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-primary/10 text-primary">Sale</span>
                        </div>
                        <img src="/images/product/3.png" alt="" class="w-full h-full">
                    </div>
                </div>

                <div class="border-t border-dashed border-default-200 p-4">
                    <div class="mb-4">
                        <a href="{{ url('second', ['products', 'details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">Grapes</a>
                    </div>

                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="flex items-center gap-2">
                            <span class="h-5 w-5 inline-flex items-center justify-center bg-primary text-white rounded-full"><i class="ti ti-star-filled text-sm"></i></span>
                            <span class="text-sm text-default-950 from-inherit">4.2</span>
                        </span>

                        <div class="relative z-10 inline-flex justify-between border border-default-200 p-1 rounded-full" data-hs-input-number="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-decrement="">
                                <i class="ti ti-minus"></i>
                            </button>
                            <input type="number" class="w-8 border-0 text-sm text-center text-default-800 focus:ring-0 p-0 bg-transparent" value="1" data-hs-input-number-input="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-increment="">
                                <i class="ti ti-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-semibold text-xl text-primary">$22 <span class="text-default-400 text-base line-through">$32</span> </h4>
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white relative z-10">
                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                            <span>Add to cart</span>
                        </a><!-- end btn -->
                    </div>
                </div>
            </div><!-- end card -->

            <div class="border border-default-200 rounded-xl overflow-hidden duration-500 hover:border-primary relative">
                <div class="p-4">
                    <div class="relative">
                        <img src="/images/product/4.png" alt="" class="w-full h-full">
                    </div>
                </div>

                <div class="border-t border-dashed border-default-200 p-4">
                    <div class="mb-4">
                        <a href="{{ url('second', ['products', 'details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">Banana Chips</a>
                    </div>

                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="flex items-center gap-2">
                            <span class="h-5 w-5 inline-flex items-center justify-center bg-primary text-white rounded-full"><i class="ti ti-star-filled text-sm"></i></span>
                            <span class="text-sm text-default-950 from-inherit">3.7</span>
                        </span>

                        <div class="relative z-10 inline-flex justify-between border border-default-200 p-1 rounded-full" data-hs-input-number="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-decrement="">
                                <i class="ti ti-minus"></i>
                            </button>
                            <input type="number" class="w-8 border-0 text-sm text-center text-default-800 focus:ring-0 p-0 bg-transparent" value="1" data-hs-input-number-input="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-increment="">
                                <i class="ti ti-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-semibold text-xl text-primary">$8</h4>
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white relative z-10">
                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                            <span>Add to cart</span>
                        </a><!-- end btn -->
                    </div>
                </div>
            </div><!-- end card -->

            <div class="border border-default-200 rounded-xl overflow-hidden duration-500 hover:border-primary relative">
                <div class="p-4">
                    <div class="relative">
                        <img src="/images/product/5.png" alt="" class="w-full h-full">
                        <div class="absolute top-0 end-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-red-500/10 text-red-500">Hot</span>
                        </div>
                    </div>
                </div>

                <div class="border-t border-dashed border-default-200 p-4">
                    <div class="mb-4">
                        <a href="{{ url('second', ['products', 'details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">ProtinX</a>
                    </div>

                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="flex items-center gap-2">
                            <span class="h-5 w-5 inline-flex items-center justify-center bg-primary text-white rounded-full"><i class="ti ti-star-filled text-sm"></i></span>
                            <span class="text-sm text-default-950 from-inherit">4.7</span>
                        </span>

                        <div class="relative z-10 inline-flex justify-between border border-default-200 p-1 rounded-full" data-hs-input-number="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-decrement="">
                                <i class="ti ti-minus"></i>
                            </button>
                            <input type="number" class="w-8 border-0 text-sm text-center text-default-800 focus:ring-0 p-0 bg-transparent" value="1" data-hs-input-number-input="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-increment="">
                                <i class="ti ti-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-semibold text-xl text-primary">$66 </h4>
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white relative z-10">
                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                            <span>Add to cart</span>
                        </a><!-- end btn -->
                    </div>
                </div>
            </div><!-- end card -->

            <div class="border border-default-200 rounded-xl overflow-hidden duration-500 hover:border-primary relative">
                <div class="p-4">
                    <div class="relative">
                        <img src="/images/product/6.png" alt="" class="w-full h-full">
                        <div class="absolute top-0 start-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-primary/10 text-primary">Sale</span>
                        </div>
                    </div>
                </div>

                <div class="border-t border-dashed border-default-200 p-4">
                    <div class="mb-4">
                        <a href="{{ url('second', ['products', 'details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">Nuts &amp; Berries</a>
                    </div>

                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="flex items-center gap-2">
                            <span class="h-5 w-5 inline-flex items-center justify-center bg-primary text-white rounded-full"><i class="ti ti-star-filled text-sm"></i></span>
                            <span class="text-sm text-default-950 from-inherit">4.9</span>
                        </span>

                        <div class="relative z-10 inline-flex justify-between border border-default-200 p-1 rounded-full" data-hs-input-number="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-decrement="">
                                <i class="ti ti-minus"></i>
                            </button>
                            <input type="number" class="w-8 border-0 text-sm text-center text-default-800 focus:ring-0 p-0 bg-transparent" value="1" data-hs-input-number-input="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-increment="">
                                <i class="ti ti-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-semibold text-xl text-primary">$74 <span class="text-default-400 text-base line-through">$89</span> </h4>
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white relative z-10">
                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                            <span>Add to cart</span>
                        </a><!-- end btn -->
                    </div>
                </div>
            </div><!-- end card -->

            <div class="border border-default-200 rounded-xl overflow-hidden duration-500 hover:border-primary relative">
                <div class="p-4">
                    <div class="relative">
                        <img src="/images/product/7.png" alt="" class="w-full h-full">
                        <div class="absolute top-0 start-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-primary/10 text-primary">Sale</span>
                        </div>
                        <div class="absolute top-0 end-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-red-500/10 text-red-500">Hot</span>
                        </div>
                    </div>
                </div>

                <div class="border-t border-dashed border-default-200 p-4">
                    <div class="mb-4">
                        <a href="{{ url('second', ['products', 'details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">Avocado</a>
                    </div>

                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="flex items-center gap-2">
                            <span class="h-5 w-5 inline-flex items-center justify-center bg-primary text-white rounded-full"><i class="ti ti-star-filled text-sm"></i></span>
                            <span class="text-sm text-default-950 from-inherit">4.6</span>
                        </span>

                        <div class="relative z-10 inline-flex justify-between border border-default-200 p-1 rounded-full" data-hs-input-number="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-decrement="">
                                <i class="ti ti-minus"></i>
                            </button>
                            <input type="number" class="w-8 border-0 text-sm text-center text-default-800 focus:ring-0 p-0 bg-transparent" value="1" data-hs-input-number-input="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-increment="">
                                <i class="ti ti-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-semibold text-xl text-primary">$46 <span class="text-default-400 text-base line-through">$89</span> </h4>
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white relative z-10">
                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                            <span>Add to cart</span>
                        </a><!-- end btn -->
                    </div>
                </div>
            </div><!-- end card -->

            <div class="border border-default-200 rounded-xl overflow-hidden duration-500 hover:border-primary relative">
                <div class="p-4">
                    <div class="relative">
                        <img src="/images/product/8.png" alt="" class="w-full h-full">
                        <div class="absolute top-0 end-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-red-500/10 text-red-500">Hot</span>
                        </div>
                    </div>
                </div>

                <div class="border-t border-dashed border-default-200 p-4">
                    <div class="mb-4">
                        <a href="{{ url('second', ['products', 'details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">Chicken Meat</a>
                    </div>

                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="flex items-center gap-2">
                            <span class="h-5 w-5 inline-flex items-center justify-center bg-primary text-white rounded-full"><i class="ti ti-star-filled text-sm"></i></span>
                            <span class="text-sm text-default-950 from-inherit">4.3</span>
                        </span>

                        <div class="relative z-10 inline-flex justify-between border border-default-200 p-1 rounded-full" data-hs-input-number="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-decrement="">
                                <i class="ti ti-minus"></i>
                            </button>
                            <input type="number" class="w-8 border-0 text-sm text-center text-default-800 focus:ring-0 p-0 bg-transparent" value="1" data-hs-input-number-input="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-increment="">
                                <i class="ti ti-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-semibold text-xl text-primary">$59</h4>
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white relative z-10">
                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                            <span>Add to cart</span>
                        </a><!-- end btn -->
                    </div>
                </div>
            </div><!-- end card -->

            <div class="border border-default-200 rounded-xl overflow-hidden duration-500 hover:border-primary relative">
                <div class="p-4">
                    <div class="relative">
                        <img src="/images/product/9.png" alt="" class="w-full h-full">
                    </div>
                </div>

                <div class="border-t border-dashed border-default-200 p-4">
                    <div class="mb-4">
                        <a href="{{ url('second', ['products', 'details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">Watermelon</a>
                    </div>

                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="flex items-center gap-2">
                            <span class="h-5 w-5 inline-flex items-center justify-center bg-primary text-white rounded-full"><i class="ti ti-star-filled text-sm"></i></span>
                            <span class="text-sm text-default-950 from-inherit">4.3</span>
                        </span>

                        <div class="relative z-10 inline-flex justify-between border border-default-200 p-1 rounded-full" data-hs-input-number="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-decrement="">
                                <i class="ti ti-minus"></i>
                            </button>
                            <input type="number" class="w-8 border-0 text-sm text-center text-default-800 focus:ring-0 p-0 bg-transparent" value="1" data-hs-input-number-input="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-increment="">
                                <i class="ti ti-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-semibold text-xl text-primary">$42</h4>
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white relative z-10">
                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                            <span>Add to cart</span>
                        </a><!-- end btn -->
                    </div>
                </div>
            </div><!-- end card -->

            <div class="border border-default-200 rounded-xl overflow-hidden duration-500 hover:border-primary relative">
                <div class="p-4">
                    <div class="relative">
                        <img src="/images/product/11.png" alt="" class="w-full h-full">
                        <div class="absolute top-0 start-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-primary/10 text-primary">Sale</span>
                        </div>
                        <div class="absolute top-0 end-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-red-500/10 text-red-500">Hot</span>
                        </div>
                    </div>
                </div>

                <div class="border-t border-dashed border-default-200 p-4">
                    <div class="mb-4">
                        <a href="{{ url('second', ['products', 'details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">Kiwi</a>
                    </div>

                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="flex items-center gap-2">
                            <span class="h-5 w-5 inline-flex items-center justify-center bg-primary text-white rounded-full"><i class="ti ti-star-filled text-sm"></i></span>
                            <span class="text-sm text-default-950 from-inherit">4.3</span>
                        </span>

                        <div class="relative z-10 inline-flex justify-between border border-default-200 p-1 rounded-full" data-hs-input-number="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-decrement="">
                                <i class="ti ti-minus"></i>
                            </button>
                            <input type="number" class="w-8 border-0 text-sm text-center text-default-800 focus:ring-0 p-0 bg-transparent" value="1" data-hs-input-number-input="">
                            <button class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center" type="button" data-hs-input-number-increment="">
                                <i class="ti ti-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="font-semibold text-xl text-primary">$68 <span class="text-default-400 text-base line-through">$77</span> </h4>
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white relative z-10">
                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                            <span>Add to cart</span>
                        </a><!-- end btn -->
                    </div>
                </div>
            </div><!-- end card --> --}}
            </div>

            <div class="pt-10">
                <div class="flex flex-wrap gap-6 items-center justify-end">
                    {{ $Produk->links('vendor.pagination.simple-tailwind') }}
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
