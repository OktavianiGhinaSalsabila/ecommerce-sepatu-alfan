@extends('layouts.base')

@section('content')
    @include('layouts.shared.navbar')

    @include('layouts.shared.mobile-nav')

    {{-- @include('layouts.shared.page-title' ,['subtitle' => 'Product', 'title' => 'Detail']) --}}

    <section class="py-10 mt-20">
        <div class="container">
            <div class="grid lg:grid-cols-12 gap-10">
                <div class="lg:col-span-4">
                    <div class="grid grid-cols-1 gap-6">
                        <div class="col-span-1">
                            <div class="swiper product-swiper border border-default-200 rounded-xl">
                                <div class="swiper-wrapper">
                                    @forelse ($productVariant->variantImage as $variant)
                                        {{-- @if ($variant->fotoProduk) --}}
                                        <div class="swiper-slide">
                                            <div class="h-full w-full flex items-center justify-center">
                                                <img src="{{ asset('storage/' . $variant->image_path) }}"
                                                    class="h-full w-full mx-auto">
                                            </div>
                                        </div>
                                        {{-- @endif --}}
                                    @empty
                                        <div class="swiper-slide">
                                            <div class="h-full w-full flex items-center justify-center">
                                                <img src="{{ asset('images/no-image.png') }}"
                                                    class="h-full w-full mx-auto">
                                            </div>
                                        </div>
                                    @endforelse

                                </div>
                            </div>
                            <!-- end swiper nav slide -->
                        </div><!-- end grid-cols -->

                        <div class="col-span-1">
                            <div class="swiper product-swiper-pagination justify-center py-2">
                                <div class="swiper-wrapper justify-center gap-2 w-full">
                                    @forelse ($productVariant->variantImage as $variant)
                                        {{-- @if ($variant->fotoProduk) --}}
                                        <div class="swiper-slide cursor-pointer ...">
                                            <img src="{{ asset('storage/' . $variant->image_path) }}"
                                                class="w-full h-full rounded">
                                        </div>
                                        {{-- @endif --}}
                                    @empty
                                        <div class="swiper-slide cursor-pointer ...">
                                            <img src="{{ asset('images/no-image.png') }}"
                                                class="w-full h-full rounded">
                                        </div>
                                    @endforelse

                                </div>
                            </div>
                            <!-- end swiper thumbnail slide -->
                        </div><!-- end grid-cols -->
                    </div><!-- end grid -->
                </div><!-- end grid-cols -->

                <div class="lg:col-span-8">
                    <div class="">
                        <h6 class="text-base text-default-800 mb-2">
                            {{-- <span>Category : </span> --}}
                            <span class="text-default-400">{{ $productVariant->product->gender}}</span>
                        </h6>
                        <h3 class="mb-4 font-semibold text-3xl text-default-800">
                            {{ $productVariant->product->name }}
                            {{-- <span class="inline-flex items-center justify-center align-middle bg-orange-600/20 text-orange-500 py-1 px-2 mb-4 md:mb-0 rounded text-xs font-normal">In Stock</span> --}}
                        </h3>
                        <p class="text-base text-default-700 mb-4">{!! $productVariant->product->description!!}</p>

                        <div class="my-6">
                            <!-- Pilihan Warna -->
                            <div class="mb-4">
                                <h6 class="text-base text-default-800 mb-2">Pilih Warna :</h6>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($colors as $color)
                                        <a href="{{ route('products.details', $color->id) }}"
                                            class="px-4 py-2 border rounded-lg text-sm font-medium transition-all
                                            {{ $color->color_name == $productVariant->color_name
                                                ? 'border-primary bg-primary text-white'
                                                : 'border-default-200 text-default-600 hover:border-primary hover:text-primary' }}">
                                            {{ ucwords($color->color_name) }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Pilihan Ukuran -->
                            <div class="mb-4">
                                <h6 class="text-base text-default-800 mb-2">Pilih Ukuran ({{ ucwords($productVariant->color_name) }}) :</h6>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($sizes as $variant)
                                        <a href="{{ route('products.details', $variant->id) }}"
                                            class="px-4 py-2 border rounded-lg text-sm font-medium transition-all
                                            {{ $variant->id == $productVariant->id
                                                ? 'border-primary bg-primary text-white'
                                                : 'border-default-200 text-default-600 hover:border-primary hover:text-primary' }}">
                                            {{ $variant->size_number }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <h6 class="text-base text-default-800 mb-2">
                                <span>Category : </span>
                                <span
                                    class="text-default-400">{{ ucwords($productVariant->product->kategoriProduk->nama_kategori) }}</span>
                            </h6>
                            <h6 class="text-base text-default-800">
                                <span>Brand:</span>
                                <span
                                    class="text-default-400">{{ ucwords($productVariant->product->brand->nama_brand) }}</span>
                            </h6>

                            <h3 class="mb-4 font-semibold text-3xl text-default-800 mt-4 flex items-center gap-3">
                                @if($productVariant->activePromotionItem)
                                    <div class="flex flex-col">
                                        <span class="text-lg text-default-400 line-through">
                                            Rp {{ number_format($productVariant->selling_price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-red-600 font-bold">
                                            Rp {{ number_format($productVariant->activePromotionItem->discount_price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 py-1 px-3 rounded-lg text-sm font-bold bg-red-600 text-white shadow-lg shadow-red-500/30">
                                        <i class="ti ti-ticket"></i> 12.12
                                    </span>
                                @else
                                    Rp {{ number_format($productVariant->selling_price, 0, ',', '.') }}
                                @endif

                                @if($productVariant->quantity > 0)
                                    <span class="inline-flex items-center justify-center align-middle bg-green-600/20 text-green-600 py-1 px-2 ms-2 rounded text-xs font-medium">
                                        Stok: {{ $productVariant->quantity }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center align-middle bg-red-600/20 text-red-600 py-1 px-2 ms-2 rounded text-xs font-medium">
                                        Habis
                                    </span>
                                @endif
                            </h3>
                        </div><!-- end category && Tags -->

                        <form action="{{ route('addtocart', $productVariant->id) }}" method="POST">
                            @csrf
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-medium">Quantity :-</p>
                                <div class="relative z-10 inline-flex justify-between border border-default-200 p-1 rounded-full"
                                    data-hs-input-number="">
                                    <button
                                        class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center"
                                        type="button" data-hs-input-number-decrement="">
                                        <i class="ti ti-minus"></i>
                                    </button>
                                    <input type="number" name="quantity"
                                        class="w-8 border-0 text-sm text-center text-default-800 focus:ring-0 p-0 bg-transparent"
                                        value="1" data-hs-input-number-input="">
                                    <button
                                        class="shrink bg-default-200 text-default-800 rounded-full h-6 w-6 text-sm inline-flex items-center justify-center"
                                        type="button" data-hs-input-number-increment="">
                                        <i class="ti ti-plus"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2 items-center capitalize mt-6 w-full">
                                <button type="submit" {{ $productVariant->quantity <= 0 ? 'disabled' : '' }}
                                    class="p-1 pe-4 flex items-center justify-center gap-2 rounded-2xl border border-b-2 border-primary-600 text-white bg-primary-600 backdrop-blur-xl hover:text-white hover:border-primary-700 hover:bg-primary-700 drop-shadow-lg transition-all duration-300 group disabled:opacity-50 disabled:cursor-not-allowed disabled:bg-gray-400 disabled:border-gray-400">
                                    <span
                                        class="h-10 w-10 flex items-center justify-center bg-white/20 backdrop-blur-xl rounded-xl text-white group-hover:bg-white/20 transition-all duration-300">
                                        <i class="ti ti-shopping-bag text-xl"></i>
                                    </span>
                                    <span class="text-base font-semibold">Add To Cart</span>
                                </button>
                            </form>
                                        {{-- <button type="button" class="p-1 pe-4 flex items-center justify-center gap-2 rounded-2xl border border-b-2 border-primary-600 text-white bg-primary-600 backdrop-blur-xl hover:text-white hover:border-primary-700 hover:bg-primary-700 drop-shadow-lg transition-all duration-300 group">
                                    <span class="h-10 w-10 flex items-center justify-center bg-white/20 backdrop-blur-xl rounded-xl text-white group-hover:bg-white/20 transition-all duration-300">
                                        <i class="ti ti-credit-card text-xl"></i>
                                    </span>
                                    <span class="text-base font-semibold">Buy Now</span>
                                </button> --}}
                                <form action="{{ route('wishlist.add') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="product_variant_id" value="{{ $productVariant->id }}">
                                    <button type="submit"
                                        class="p-1 pe-4 flex items-center justify-center gap-2 rounded-2xl border border-b-2 border-red-600 text-white bg-red-600 backdrop-blur-xl hover:text-white hover:border-red-700 hover:bg-red-700 drop-shadow-lg transition-all duration-300 group">
                                        <span
                                            class="h-10 w-10 flex items-center justify-center bg-white/20 backdrop-blur-xl rounded-xl text-white group-hover:bg-white/20 transition-all duration-300">
                                            <i class="ti ti-heart text-xl"></i>
                                        </span>
                                        <span class="text-base font-semibold">Add To Wishlist</span>
                                    </button>
                                </form>
                            </div><!-- end btn -->
                    </div>
                </div><!-- end grid-cols -->
            </div><!-- end grid -->
        </div><!-- end container -->
    </section>

    {{-- Section Ulasan Produk --}}
    <section class="py-10">
        <div class="container">
            <div class="border border-default-200 rounded-2xl p-6 md:p-10">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                    <h2 class="text-2xl font-semibold text-default-800">
                        <i class="ti ti-star mr-2"></i>Ulasan Pelanggan
                    </h2>
                    @php
                        $reviews = \App\Models\UlasanProduk::where('produk_id', $productVariant->product_id)
                            ->approved()
                            ->with(['user', 'fotoUlasan'])
                            ->orderBy('created_at', 'desc')
                            ->get();
                        $avgRating = $reviews->avg('rating') ?? 0;
                        $totalReviews = $reviews->count();
                    @endphp
                    <div class="flex items-center gap-3">
                        <div class="flex gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="ti ti-star-filled text-xl {{ $i <= round($avgRating) ? 'text-yellow-400' : 'text-default-300' }}"></i>
                            @endfor
                        </div>
                        <span class="text-lg font-semibold text-default-900">{{ number_format($avgRating, 1) }}</span>
                        <span class="text-default-500">({{ $totalReviews }} ulasan)</span>
                    </div>
                </div>

                @if($reviews->count() > 0)
                    {{-- Rating Summary --}}
                    <div class="grid md:grid-cols-4 gap-6 mb-8 pb-8 border-b border-default-200">
                        <div class="md:col-span-1">
                            <div class="text-center p-6 bg-default-50 rounded-xl">
                                <div class="text-5xl font-bold text-default-900 mb-2">{{ number_format($avgRating, 1) }}</div>
                                <div class="flex justify-center gap-0.5 mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="ti ti-star-filled {{ $i <= round($avgRating) ? 'text-yellow-400' : 'text-default-300' }}"></i>
                                    @endfor
                                </div>
                                <p class="text-sm text-default-500">{{ $totalReviews }} ulasan</p>
                            </div>
                        </div>
                        <div class="md:col-span-3">
                            <div class="space-y-2">
                                @for($star = 5; $star >= 1; $star--)
                                    @php
                                        $starCount = $reviews->where('rating', $star)->count();
                                        $percentage = $totalReviews > 0 ? ($starCount / $totalReviews) * 100 : 0;
                                    @endphp
                                    <div class="flex items-center gap-3">
                                        <span class="text-sm text-default-600 w-8">{{ $star }} <i class="ti ti-star-filled text-yellow-400"></i></span>
                                        <div class="flex-1 h-2 bg-default-200 rounded-full overflow-hidden">
                                            <div class="h-full bg-yellow-400 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                        <span class="text-sm text-default-500 w-12">{{ $starCount }}</span>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>

                    {{-- Review List --}}
                    <div class="space-y-6">
                        @foreach($reviews as $review)
                            <div class="border-b border-default-200 pb-6 last:border-0">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                        @if($review->user->avatar)
                                            <img src="{{ asset('storage/' . $review->user->avatar) }}" class="w-12 h-12 rounded-full object-cover">
                                        @else
                                            <span class="text-primary font-semibold text-lg">{{ strtoupper(substr($review->user->name, 0, 1)) }}</span>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between mb-2">
                                            <div>
                                                <h5 class="font-semibold text-default-900">{{ $review->user->name }}</h5>
                                                <div class="flex items-center gap-2">
                                                    <div class="flex gap-0.5">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <i class="ti ti-star-filled text-sm {{ $i <= $review->rating ? 'text-yellow-400' : 'text-default-300' }}"></i>
                                                        @endfor
                                                    </div>
                                                    <span class="text-xs text-default-500">{{ $review->created_at->format('d M Y') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        @if($review->title)
                                            <h6 class="font-medium text-default-800 mb-1">{{ $review->title }}</h6>
                                        @endif
                                        <p class="text-default-600">{{ $review->comment ?: 'Tidak ada komentar' }}</p>

                                        @if($review->fotoUlasan->count() > 0)
                                            <div class="flex flex-wrap gap-2 mt-3">
                                                @foreach($review->fotoUlasan as $foto)
                                                    <a href="{{ asset('storage/' . $foto->photo_url) }}" target="_blank">
                                                        <img src="{{ asset('storage/' . $foto->photo_url) }}" alt="Foto Ulasan"
                                                            class="w-20 h-20 object-cover rounded-lg border border-default-200 hover:opacity-75 transition-opacity">
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="bg-default-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="ti ti-message-off text-3xl text-default-400"></i>
                        </div>
                        <h4 class="text-lg font-medium text-default-800 mb-2">Belum ada ulasan</h4>
                        <p class="text-default-500">Jadilah yang pertama memberikan ulasan untuk produk ini!</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- <section class="py-10">
    <div class="container">
        <div class="border border-default-200 rounded-2xl p-10">
            <div class="flex flex-wrap items-center justify-between gap-6 mb-10">
                <h1 class="inline-block text-2xl font-semibold text-default-800">Review & Information</h1>
                <nav class="flex flex-wrap gap-x-4 gap-y-2 lg:mt-0 mt-4" aria-label="Tabs" role="tablist">
                    <button type="button" class="hs-tab-active:border-primary/10 hs-tab-active:bg-primary/10 hs-tab-active:text-primary py-2.5 px-4 inline-flex items-center justify-center gap-2 border border-default-200 lg:text-base text-sm rounded-lg whitespace-nowrap text-default-800 hover:text-primary max-sm:w-full font-medium active" id="descriptions-item" data-hs-tab="#descriptions" aria-controls="descriptions" role="tab">
                        Descriptions
                    </button>
                    <button type="button" class="hs-tab-active:border-primary/10 hs-tab-active:bg-primary/10 hs-tab-active:text-primary py-2.5 px-4 inline-flex items-center justify-center gap-2 border border-default-200 lg:text-base text-sm rounded-lg whitespace-nowrap text-default-800 hover:text-primary max-sm:w-full font-medium" id="additional-information-item" data-hs-tab="#additional-information" aria-controls="additional-information" role="tab">
                        Additional Information
                    </button>
                    <button type="button" class="hs-tab-active:border-primary/10 hs-tab-active:bg-primary/10 hs-tab-active:text-primary py-2.5 px-4 inline-flex items-center justify-center gap-2 border border-default-200 lg:text-base text-sm rounded-lg whitespace-nowrap text-default-800 hover:text-primary max-sm:w-full font-medium" id="customer-feedback-item" data-hs-tab="#customer-feedback" aria-controls="product-details-tab" role="tab">
                        Customer Feedback
                    </button>
                </nav><!-- end nav -->
            </div>

            <div class="mt-6">
                <div id="descriptions" role="tabpanel" aria-labelledby="descriptions-item">
                    <div class="">
                        <p class="text-base text-default-600 mb-10">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam.</p>
                        <p class="text-base text-default-600 mb-10">At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium volupthum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident, similique sunt in culpa qui officia deserunt mollitia animi</p>

                        <div class="space-y-4 mb-10">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center justify-center bg-primary/10 text-primary rounded-full h-5 w-5">
                                    <i class="ti ti-checks text-xs"></i>
                                </span>
                                <p class="text-base text-default-600">100 g of fresh leaves provides.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center justify-center bg-primary/10 text-primary rounded-full h-5 w-5">
                                    <i class="ti ti-checks text-xs"></i>
                                </span>
                                <p class="text-base text-default-600">Aliquam ac est at augue volutpat elementum.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center justify-center bg-primary/10 text-primary rounded-full h-5 w-5">
                                    <i class="ti ti-checks text-xs"></i>
                                </span>
                                <p class="text-base text-default-600">Quisque nec enim eget sapien molestie.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center justify-center bg-primary/10 text-primary rounded-full h-5 w-5">
                                    <i class="ti ti-checks text-xs"></i>
                                </span>
                                <p class="text-base text-default-600">Proin convallis odio volutpat finibus posuere.</p>
                            </div>
                        </div>

                        <p class="text-base text-default-600 mb-6">Cras et diam maximus, accumsan sapien et, sollicitudin velit. Nulla blandit eros non turpis lobortis iaculis at ut Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore ullamco laboris nisi ut aliquip.</p>

                        <div class="max-w-3xl border border-default-200 rounded-lg p-6">
                            <div class="grid md:grid-cols-2">
                                <div class="flex  items-center">
                                    <i data-lucide="tag" class="text-primary w-8 h-8 me-4"></i>
                                    <div class="">
                                        <h6 class="text-base font-semibold text-default-800 mb-2">50% Discount</h6>
                                        <p>Save your 50% money with us</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <i data-lucide="hop-off" class="text-primary w-8 h-8 me-4"></i>
                                    <div class="">
                                        <h6 class="text-base font-semibold text-default-800">100% Organic</h6>
                                        <p>100% Organic Vegetables</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- end grid -->
                </div><!-- end descriptions -->

                <div id="additional-information" class="hidden" role="tabpanel" aria-labelledby="additional-information-item">
                    <div class="">
                        <div class="mb-10">
                            <table class="w-full">
                                <tbody class="">
                                    <tr>
                                        <td class="text-base text-default-700 font-semibold py-2 w-36">Weight :</td>
                                        <td class="text-base text-default-600 py-2">03</td>
                                    </tr>
                                    <tr>
                                        <td class="text-base text-default-700 font-semibold py-2 w-36">Color :</td>
                                        <td class="text-base text-default-600 py-2">Green</td>
                                    </tr>
                                    <tr>
                                        <td class="text-base text-default-700 font-semibold py-2 w-36">Type :</td>
                                        <td class="text-base text-default-600 py-2">Organic</td>
                                    </tr>
                                    <tr>
                                        <td class="text-base text-default-700 font-semibold py-2 w-36">Category :</td>
                                        <td class="text-base text-default-600 py-2">Vegetables</td>
                                    </tr>
                                    <tr>
                                        <td class="text-base text-default-700 font-semibold py-2 w-36">Stock Status :</td>
                                        <td class="text-base text-default-600 py-2">Available</td>
                                    </tr>
                                    <tr>
                                        <td class="text-base text-default-700 font-semibold py-2 w-36">Tags :</td>
                                        <td class="text-base text-default-600 py-2">Vegetables, Healthy, Cabbage, Green Cabbage, Food, Salad</td>
                                    </tr>
                                    <tr>
                                        <td class="text-base text-default-700 font-semibold py-2 w-36">SKU :</td>
                                        <td class="text-base text-default-600 py-2">FWG15VFK</td>
                                    </tr>
                                    <tr>
                                        <td class="text-base text-default-700 font-semibold py-2 w-36">MFG :</td>
                                        <td class="text-base text-default-600 py-2">23 March, 2023</td>
                                    </tr>
                                    <tr>
                                        <td class="text-base text-default-700 font-semibold py-2 w-36">Stock Items :</td>
                                        <td class="text-base text-default-600 py-2">15 Items in Stock</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="max-w-3xl border border-default-200 rounded-lg p-6">
                            <div class="grid grid-cols-2">
                                <div class="flex  items-center">
                                    <i data-lucide="tag" class="text-primary w-8 h-8 me-4"></i>
                                    <div class="">
                                        <h6 class="text-base font-semibold text-default-800 mb-2">50% Discount</h6>
                                        <p>Save your 50% money with us</p>
                                    </div>
                                </div><!-- end grid-cols -->

                                <div class="flex items-center">
                                    <i data-lucide="hop-off" class="text-primary w-8 h-8 me-4"></i>
                                    <div class="">
                                        <h6 class="text-base font-semibold text-default-800">100% Organic</h6>
                                        <p>100% Organic Vegetables</p>
                                    </div>
                                </div><!-- end grid-cols -->
                            </div><!-- end grid -->
                        </div>
                    </div><!-- end grid -->
                </div><!-- end additional-information -->

                <div id="customer-feedback" class="hidden" role="tabpanel" aria-labelledby="customer-feedback-item">
                    <div class="grid lg:grid-cols-3 gap-10">
                        <div class="lg:col-span-2">
                            <div class="flex flex-col gap-4">
                                <div class="flex flex-wrap sm:flex-nowrap items-start gap-3">
                                    <div class="h-10 w-10 rounded-full">
                                        <img alt="Charlotte Beam" src="/images/avatars/3.png" class="max-w-full h-full rounded-full">
                                    </div>
                                    <div class="flex items-start w-full bg-primary/10 p-3 rounded-md">
                                        <div class="">
                                            <h6 class="text-base/none font-medium text-default-900 mb-1">Charlotte Beam</h6>
                                            <p class="text-sm text-default-600 mb-2">31 Oct 2022</p>

                                            <div class="flex items-center gap-2 mb-2">
                                                <div class="flex gap-1">
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                </div>
                                                <h6 class="text-sm font-medium text-default-600">(1.2k)</h6>
                                            </div>
                                            <p class="text-sm text-default-600">Teams consist of 15 players on each side, divided into forwards and backs.</p>
                                        </div>
                                        <button class="py-1.5 px-4 inline-flex items-center justify-center gap-2 text-xs font-medium ms-auto rounded-full bg-primary-500 text-white transition-all duration-200 hover:bg-primary-600" tabindex="0" type="button">
                                            <i class="ti ti-pencil-minus text-sm/none"></i>
                                            Reply
                                        </button>
                                    </div>
                                </div>
                                <div class="flex flex-wrap sm:flex-nowrap items-start gap-3">
                                    <div class="h-10 w-10 rounded-full">
                                        <img alt="Charlotte Beam" src="/images/avatars/6.png" class="max-w-full h-full rounded-full">
                                    </div>
                                    <div class="flex items-start w-full bg-primary/10 p-3 rounded-md">
                                        <div class="">
                                            <h6 class="text-base/none font-medium text-default-900 mb-1">Omar Thompson</h6>
                                            <p class="text-sm text-default-600 mb-2">1 Nov 2022</p>

                                            <div class="flex items-center gap-2 mb-2">
                                                <div class="flex gap-1">
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                </div>
                                                <h6 class="text-sm font-medium text-default-600">(2.9k)</h6>
                                            </div>
                                            <p class="text-sm text-default-600">The primary objective is to carry the ball over the opponent's goal line and touch it down for a try, worth 5 points.</p>
                                        </div>
                                        <button class="py-1.5 px-4 inline-flex items-center justify-center gap-2 text-xs font-medium ms-auto rounded-full bg-primary-500 text-white transition-all duration-200 hover:bg-primary-600" tabindex="0" type="button">
                                            <i class="ti ti-pencil-minus text-sm/none"></i>
                                            Reply
                                        </button>
                                    </div>
                                </div>
                                <div class="flex flex-wrap sm:flex-nowrap items-start gap-3">
                                    <div class="h-10 w-10 rounded-full">
                                        <img alt="Charlotte Beam" src="/images/avatars/7.png" class="max-w-full h-full rounded-full">
                                    </div>
                                    <div class="flex items-start w-full bg-primary/10 p-3 rounded-md">
                                        <div class="">
                                            <h6 class="text-base/none font-medium text-default-900 mb-1">Kathleen Russo</h6>
                                            <p class="text-sm text-default-600 mb-2">4 Nov 2022</p>

                                            <div class="flex items-center gap-2 mb-2">
                                                <div class="flex gap-1">
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 stroke-yellow-400"></i>
                                                </div>
                                                <h6 class="text-sm font-medium text-default-600">(3.12k)</h6>
                                            </div>
                                            <p class="text-sm text-default-600">Teams can also score points through penalty kicks (3 points) and conversions (2 points).</p>
                                        </div>
                                        <button class="py-1.5 px-4 inline-flex items-center justify-center gap-2 text-xs font-medium ms-auto rounded-full bg-primary-500 text-white transition-all duration-200 hover:bg-primary-600" tabindex="0" type="button">
                                            <i class="ti ti-pencil-minus text-sm/none"></i>
                                            Reply
                                        </button>
                                    </div>
                                </div>
                            </div><!-- end card -->
                        </div><!-- end flex -->

                        <div class="">
                            <h3 class="text-xl font-semibold text-default-700 mb-2">Be the first review on “Fresh Lettuce”</h3>
                            <p class="text-base mb-4">Your email address will not be published, Required fields are marked*</p>

                            <div class="flex items-center gap-2 mb-10">
                                <h4 class="text-lg font-medium text-default-800">Your Rating <span class="text-red-500">*</span></h4>
                                <!-- Rating -->
                                <div class="flex flex-row-reverse justify-end items-center">
                                    <input id="hs-ratings-readonly-1" type="radio" class="peer -ms-5 size-5 bg-transparent border-0 text-transparent cursor-pointer appearance-none checked:bg-none focus:bg-none focus:ring-0 focus:ring-offset-0" name="hs-ratings-readonly" value="1" checked>
                                    <label for="hs-ratings-readonly-1" class="peer-checked:text-yellow-400 text-gray-300 pointer-events-none dark:peer-checked:text-yellow-600 dark:text-gray-600">
                                        <i data-lucide="star" class="flex-shrink-0 size-5 fill-current"></i>
                                    </label>
                                    <input id="hs-ratings-readonly-2" type="radio" class="peer -ms-5 size-5 bg-transparent border-0 text-transparent cursor-pointer appearance-none checked:bg-none focus:bg-none focus:ring-0 focus:ring-offset-0" name="hs-ratings-readonly" value="2">
                                    <label for="hs-ratings-readonly-2" class="peer-checked:text-yellow-400 text-gray-300 pointer-events-none dark:peer-checked:text-yellow-600 dark:text-gray-600">
                                        <i data-lucide="star" class="flex-shrink-0 size-5 fill-current"></i>
                                    </label>
                                    <input id="hs-ratings-readonly-3" type="radio" class="peer -ms-5 size-5 bg-transparent border-0 text-transparent cursor-pointer appearance-none checked:bg-none focus:bg-none focus:ring-0 focus:ring-offset-0" name="hs-ratings-readonly" value="3">
                                    <label for="hs-ratings-readonly-3" class="peer-checked:text-yellow-400 text-gray-300 pointer-events-none dark:peer-checked:text-yellow-600 dark:text-gray-600">
                                        <i data-lucide="star" class="flex-shrink-0 size-5 fill-current"></i>
                                    </label>
                                    <input id="hs-ratings-readonly-4" type="radio" class="peer -ms-5 size-5 bg-transparent border-0 text-transparent cursor-pointer appearance-none checked:bg-none focus:bg-none focus:ring-0 focus:ring-offset-0" name="hs-ratings-readonly" value="4">
                                    <label for="hs-ratings-readonly-4" class="peer-checked:text-yellow-400 text-gray-300 pointer-events-none dark:peer-checked:text-yellow-600 dark:text-gray-600">
                                        <i data-lucide="star" class="flex-shrink-0 size-5 fill-current"></i>
                                    </label>
                                    <input id="hs-ratings-readonly-5" type="radio" class="peer -ms-5 size-5 bg-transparent border-0 text-transparent cursor-pointer appearance-none checked:bg-none focus:bg-none focus:ring-0 focus:ring-offset-0" name="hs-ratings-readonly" value="5">
                                    <label for="hs-ratings-readonly-5" class="peer-checked:text-yellow-400 text-gray-300 pointer-events-none dark:peer-checked:text-yellow-600 dark:text-gray-600">
                                        <i data-lucide="star" class="flex-shrink-0 size-5 fill-current"></i>
                                    </label>
                                </div>
                                <!-- End Rating -->
                            </div>

                            <form action="">
                                <div class="grid md:grid-cols-12 gap-6">
                                    <div class="md:col-span-6">
                                        <label for="name" class="mb-2.5 block text-sm font-medium text-default-700">Name <span class="text-red-500">*</span></label>
                                        <input type="text" id="name" class="py-2.5 text-sm block w-full rounded-md border-default-200 focus:ring-0 focus:border-primary dark:bg-default-50" />
                                    </div>
                                    <div class="md:col-span-6">
                                        <label for="e_mail" class="mb-2.5 block text-sm font-medium text-default-700">Email <span class="text-red-500">*</span></label>
                                        <input type="text" id="e_mail" class="py-2.5 text-sm block w-full rounded-md border-default-200 focus:ring-0 focus:border-primary dark:bg-default-50" />
                                    </div>
                                    <div class="md:col-span-12">
                                        <label for="e_mail" class="mb-2.5 block text-sm font-medium text-default-700">Your Review <span class="text-red-500">*</span></label>
                                        <input type="email" id="e_mail" class="py-2.5 text-sm block w-full rounded-md border-default-200 focus:ring-0 focus:border-primary dark:bg-default-50" />
                                    </div>
                                    <div class="md:col-span-12">
                                        <div class="flex items-center gap-2 mb-6">
                                            <input type="checkbox" class="shrink-0 mt-0.5 border-default-200 rounded text-primary pointer-events-none bg-transparent focus:ring-primary" id="comment">
                                            <label for="comment" class="text-sm text-default-600">Save name, Email in this browser for the comment</label>
                                        </div>
                                        <a href="#" class="inline-flex items-center justify-center rounded-lg bg-primary px-6 py-2.5 text-center text-sm font-medium text-white shadow-sm transition-all duration-200 hover:bg-primary-600">Submit</a>
                                    </div>
                                </div>
                            </form>
                        </div><!-- end grid-cols -->
                    </div><!-- end grid -->
                </div><!-- end customer-feedback -->
            </div>
        </div>
    </div><!-- end container -->
</section> --}}

    {{-- <section class="py-10">
    <div class="container">
        <div class="mb-6">
            <h1 class="inline-block text-2xl font-semibold text-default-800">Related Product</h1>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-5 gap-6 mt-5">
            <div class="border border-default-200 rounded-xl overflow-hidden duration-500 hover:border-primary relative">
                <div class="p-4">
                    <div class="relative">
                        <div class="absolute top-0 start-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-primary/10 text-primary">Sale</span>
                        </div>
                        <div class="absolute top-0 end-0">
                            <span class="inline-flex items-center gap-1.5 py-1 px-4 rounded-lg text-sm font-medium bg-red-500/10 text-red-500">Hot</span>
                        </div>
                        <img src="/images/product/1.png" alt="" class="w-full h-full">
                    </div>
                </div>

                <div class="border-t border-dashed border-default-200 p-4">
                    <div class="mb-4">
                        <a href="{{ url('second',['products','details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">Banana</a>
                    </div>

                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="flex items-center gap-2">
                            <span class="h-5 w-5 inline-flex items-center justify-center bg-primary text-white rounded-full"><i class="ti ti-star-filled text-sm"></i></span>
                            <span class="text-sm text-default-950 from-inherit">4.5</span>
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
                        <h4 class="font-semibold text-xl text-primary">$15 <span class="text-default-400 text-base line-through">$25</span> </h4>
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white">
                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                            <span>Add to cart</span>
                        </a><!-- end btn -->
                    </div>
                </div>
            </div><!-- end card -->

            <div class="border border-default-200 rounded-xl overflow-hidden duration-500 hover:border-primary relative">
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
                        <a href="{{ url('second',['products','details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">Shale Snacks</a>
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
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white">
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
                        <a href="{{ url('second',['products','details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">Grapes</a>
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
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white">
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
                        <a href="{{ url('second',['products','details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">Banana Chips</a>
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
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white">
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
                        <a href="{{ url('second',['products','details']) }}" class="text-default-600 text-xl font-semibold line-clamp-1 after:absolute after:inset-0 after:z-0">ProtinX</a>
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
                        <a href="{{ url('second', ['pages', 'cart']) }}" class="shrink flex items-center justify-center rounded-lg bg-primary/20 text-primary px-6 py-2.5 text-center text-sm font-medium shadow-sm transition-all duration-200 hover:bg-primary hover:text-white">
                            <i class="ti ti-shopping-bag text-xl me-2"></i>
                            <span>Add to cart</span>
                        </a><!-- end btn -->
                    </div>
                </div>
            </div><!-- end card -->
        </div>
    </div><!-- end container -->
</section> --}}


    @include('layouts.shared.footer')
@endsection

@section('script')
    @vite(['resources/js/product-detail.js'])
    <script>
        document.getElementById('size-select').addEventListener('change', function() {
            window.location.href = this.value;
        });
    </script>
@endsection
