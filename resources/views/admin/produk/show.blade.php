@extends('layouts.admin')

@section('content')
    <div class="p-6  space-y-6">
        @include('layouts.shared.admin-page-title', ['subtitle' => 'Admin', 'title' => 'Detail Produk'])

        <!-- Header Actions -->
        <div class="flex justify-between items-center">
            <a href="{{ route('produk.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-default-50 border border-default-200 rounded-lg hover:bg-default-50 transition-colors">
                <i class="ti ti-arrow-left text-lg"></i>
                <span class="font-medium">Kembali</span>
            </a>
            <div class="flex gap-2">
                <a href="{{ route('produk.edit', $product->id) }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors shadow-lg shadow-primary/30">

                    <span class="font-medium">Edit Produk</span>
                </a>
                <form action="{{ route('produk.destroy', $product->id) }}" method="POST" class="inline"
                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors shadow-lg shadow-red-500/30">

                        <span class="font-medium">Hapus</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content - Left Side -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Product Images -->
                {{-- <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="p-6">
                        @php
                            $variants = $product->productVariants;
                            // dd($variants);
                        @endphp

                        @if ($variants->isNotEmpty())

                    @php
                        $firstVariant = $variants->first();
                    @endphp
                    </div>

                    <!-- MAIN IMAGE (hanya 1) -->
                    <div class="mb-4 rounded-lg overflow-hidden bg-default-100 aspect-square flex items-center justify-center">
                        <img id="mainImage"
                           ? src="{{ asset('storage/' . $firstVariant->foto_path) }}"
                            class="w-full h-full object-contain"
                            alt="{{ $product->name }}">
                    </div>

                            <!-- Thumbnail Gallery - Variant Photos -->
                    <div>
                            @if ($variants->count() > 0)
                                <div class="grid grid-cols-5 gap-3">
                                    @foreach ($variants as $variant)

                                        @if($variantPhoto)
                                            <div class="relative rounded-lg overflow-hidden border-2 border-default-200 hover:border-primary cursor-pointer transition-colors aspect-square thumbnail-item"
                                                onclick="changeMainImage('{{ asset('storage/' . $variant->foto_path) }}', this)">
                                                <img src="{{ asset('storage/' . $variant->foto_path) }}"
                                                    class="w-full h-full object-cover" alt="{{ $variant->color_name }} - {{ $variant->size_number }}">
                                                <!-- Variant Info Overlay -->
                                                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-2">
                                                    <p class="text-white text-xs font-semibold truncate">{{ $variant->color_name }} - {{ $variant->size_number }}</p>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="aspect-square rounded-lg bg-default-100 flex items-center justify-center">
                                <div class="text-center text-default-400">
                                    <i class="ti ti-photo text-6xl mb-2"></i>
                                    <p>Belum ada varian produk</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div> --}}

                <!-- Product Information -->
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-primary/5 to-primary/10 border-b border-default-200">
                        <h3 class="text-lg font-semibold text-default-900 flex items-center gap-2">
                            <i class="ti ti-info-circle text-primary"></i>
                            Informasi Produk
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div>
                                <h1 class="text-3xl font-bold text-default-900 mb-3">{{ $product->name }}</h1>
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($product->gender)
                                        <span class="px-3 py-1 bg-primary/10 text-primary rounded-full font-medium text-sm">
                                            <i
                                                class="ti ti-gender-{{ strtolower($product->gender) == 'pria' ? 'male' : (strtolower($product->gender) == 'wanita' ? 'female' : 'bigender') }}"></i>
                                            {{ $product->gender }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- <div class="border-t border-default-200 pt-4">
                                <h4 class="text-sm font-semibold text-default-700 mb-3">Harga Modal</h4>
                                <div class="prose prose-sm max-w-none text-default-600">
                                    Rp {{ number_format($product->cost_price, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="border-t border-default-200 pt-4">
                                <h4 class="text-sm font-semibold text-default-700 mb-3">Harga Jual</h4>
                                <div class="prose prose-sm max-w-none text-default-600">
                                    Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                                </div>
                            </div> --}}

                            <div class="border-t border-default-200 pt-4">
                                <h4 class="text-sm font-semibold text-default-700 mb-3">Deskripsi</h4>
                                <div class="prose prose-sm max-w-none text-default-600">
                                    {!! $product->description ?? '<p class="text-default-400 italic">Tidak ada deskripsi</p>' !!}
                                </div>
                            </div>

                            <div class="border-t border-default-200 pt-4">
                                <h4 class="text-sm font-semibold text-default-700 mb-3">Kategori & Brand</h4>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="flex items-start gap-3 p-3 bg-default-50 rounded-lg">
                                        <div
                                            class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                                            <i class="ti ti-category text-purple-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-default-500">Kategori</p>
                                            <p class="font-semibold text-default-900">
                                                {{ $product->kategoriProduk->nama_kategori ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3 p-3 bg-default-50 rounded-lg">
                                        <div
                                            class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                                            <i class="ti ti-brand-tabler text-blue-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-default-500">Brand</p>
                                            <p class="font-semibold text-default-900">
                                                {{ $product->brand->nama_brand ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Variants -->
                @include('admin.produk.varian_produk.table')
            </div>

            <!-- Sidebar - Right Side -->
            <div class="space-y-6">
                <!-- Price Range Card -->
                {{-- @include('admin.produk.varian_produk.price-range-card') --}}

                <!-- Stock Summary Card -->
                @include('admin.produk.varian_produk.summary-card')

                <!-- Metadata Card -->
                @include('admin.produk.varian_produk.metadata-card')
            </div>
        </div>
    </div>
{{-- <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet"> --}}
@section('script')
    @vite(['resources/js/sweet-alert.js', 'resources/js/admin-product-add.js'])
@endsection

<script>
    function changeMainImage(imagePath, element) {
        document.getElementById('mainImage').src = imagePath;

        document.querySelectorAll('.thumbnail-item').forEach(item => {
            item.classList.remove('border-primary');
            item.classList.add('border-default-200');
        });

        element.classList.remove('border-default-200');
        element.classList.add('border-primary');
    }

    document.addEventListener('DOMContentLoaded', function() {
        const firstThumbnail = document.querySelector('.thumbnail-item');
        if (firstThumbnail) {
            firstThumbnail.classList.remove('border-default-200');
            firstThumbnail.classList.add('border-primary');
        }
    });
</script>
@endsection
