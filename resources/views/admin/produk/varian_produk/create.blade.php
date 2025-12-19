@extends('layouts.admin')

@section('content')
    <div class="p-6 space-y-6">
        @include('layouts.shared.admin-page-title', [
            'subtitle' => 'Admin',
            'title' => 'Tambah Varian Produk',
        ])

        <!-- Header Actions -->
        <div class="flex justify-between items-center">
            <a href="{{ route('produk.show', $product->id) }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-default-50 border border-default-200 rounded-lg hover:bg-default-50 transition-colors">
                <i class="ti ti-arrow-left text-lg"></i>
                <span class="font-medium">Kembali</span>
            </a>
        </div>

        <!-- Product Info Card -->
        <div
            class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl shadow-lg border border-blue-200 overflow-hidden dark:from-blue-900/10 dark:to-indigo-900/10">
            <div class="p-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                        <i class="ti ti-package text-blue-600 text-2xl"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-blue-700 font-medium mb-1">Menambahkan varian untuk produk:</p>
                        <h3 class="text-xl font-bold text-blue-900">{{ $product->name }}</h3>
                        <div class="mt-3 flex flex-wrap gap-3 text-sm">
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-white rounded-full text-blue-700">
                                <i class="ti ti-category text-blue-600"></i>
                                {{ $product->kategoriProduk->nama_kategori ?? '-' }}
                            </span>
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-white rounded-full text-blue-700">
                                <i class="ti ti-brand-airtable text-blue-600"></i>
                                {{ $product->brand->nama_brand ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-default-50 rounded-xl overflow-hidden">
            <form action="{{ route('produk.variants.store', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg shadow-sm">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                    clip-rule="evenodd" />
                            </svg>
                            <div>
                                <h3 class="font-semibold mb-1">Terdapat kesalahan pada form:</h3>
                                <ul class="list-disc pl-5 space-y-1 text-sm">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Informasi Varian -->
                <div
                    class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden mb-6">
                    <div class="px-6 py-4 bg-gradient-to-r from-primary/5 to-primary/10 border-b border-default-200">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                                <i class="ti ti-barcode text-primary text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-default-900">Informasi Varian</h3>
                                <p class="text-sm text-default-600">Data identifikasi varian produk</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-5">
                        <div>
                            <label for="sku" class="block text-sm font-semibold text-default-700 mb-2">
                                SKU <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="sku" id="sku" value="{{ old('sku') }}" required
                                class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                placeholder="Contoh: PRD-001-RED-42">
                            <p class="mt-1.5 text-xs text-default-500">
                                <i class="ti ti-info-circle"></i>
                                Kode unik untuk varian ini (harus unik)
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="color_name" class="block text-sm font-semibold text-default-700 mb-2">
                                    Nama Warna <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="color_name" id="color_name" value="{{ old('color_name', $sourceVariant->color_name ?? '') }}"
                                    required
                                    class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                    placeholder="Contoh: Merah, Biru, Hitam">
                                <p class="mt-1.5 text-xs text-default-500">Nama warna atau kode hex</p>
                            </div>

                            <div>
                                <label for="size_number" class="block text-sm font-semibold text-default-700 mb-2">
                                    Ukuran <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="size_number" id="size_number" value="{{ old('size_number') }}"
                                    required min="1"
                                    class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                    placeholder="Contoh: 38, 40, 42">
                                <p class="mt-1.5 text-xs text-default-500">Ukuran produk (angka)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Harga & Finansial -->
                <div
                    class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden mb-6">
                    <div
                        class="px-6 py-4 bg-gradient-to-r from-green-50 to-emerald-50 border-b border-default-200 dark:from-green-900/10">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center">
                                <i class="ti ti-currency-dollar text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-default-900">Harga & Finansial</h3>
                                <p class="text-sm text-default-600">Informasi harga modal dan harga jual</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="cost_price" class="block text-sm font-semibold text-default-700 mb-2">
                                    Harga Modal <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span
                                        class="absolute left-3 top-1/2 -translate-y-1/2 text-default-500 text-sm">Rp</span>
                                    <input type="number" step="0.01" name="cost_price" id="cost_price"
                                        value="{{ old('cost_price', $sourceVariant->cost_price ?? '') }}" required min="0"
                                        class="block w-full rounded-md py-2.5 pl-10 pr-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                        placeholder="0" oninput="calculateMargin()">
                                </div>
                                <p class="mt-1.5 text-xs text-default-500">Harga pembelian/produksi</p>
                            </div>

                            <div>
                                <label for="selling_price" class="block text-sm font-semibold text-default-700 mb-2">
                                    Harga Jual <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span
                                        class="absolute left-3 top-1/2 -translate-y-1/2 text-default-500 text-sm">Rp</span>
                                    <input type="number" step="0.01" name="selling_price" id="selling_price"
                                        value="{{ old('selling_price', $sourceVariant->selling_price ?? '') }}" required min="0"
                                        class="block w-full rounded-md py-2.5 pl-10 pr-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                        placeholder="0" oninput="calculateMargin()">
                                </div>
                                <p class="mt-1.5 text-xs text-default-500">Harga untuk dijual ke pelanggan</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stok -->
                <div
                    class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden mb-6">
                    <div
                        class="px-6 py-4 bg-gradient-to-r from-orange-50 to-amber-50 border-b border-default-200 dark:from-orange-900/10 dark:to-amber-900/10">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-orange-100 flex items-center justify-center">
                                <i class="ti ti-package text-orange-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-default-900">Stok Barang</h3>
                                <p class="text-sm text-default-600">Informasi ketersediaan stok</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-5">
                        <div>
                            <label for="quantity" class="block text-sm font-semibold text-default-700 mb-2">
                                Jumlah Stok <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 0) }}"
                                    required min="0"
                                    class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                    placeholder="0">
                                <span
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-default-500 text-sm">unit</span>
                            </div>
                            <p class="mt-1.5 text-xs text-default-500">Jumlah stok yang tersedia</p>
                        </div>

                        <div>
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" checked>
                                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                                <span class="ms-3 text-sm font-medium text-gray-900 dark:text-gray-300">Aktifkan Varian Ini</span>
                            </label>
                            <p class="mt-1 text-xs text-default-500">Jika dinonaktifkan, varian ini tidak akan muncul di halaman produk.</p>
                        </div>
                    </div>
                </div>

                <!-- Foto Varian -->
                <div
                    class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden mb-6">
                    <div
                        class="px-6 py-4 bg-gradient-to-r from-purple-50 to-pink-50 border-b border-default-200 dark:from-purple-900/10 dark:to-pink-900/10">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center">
                                <i class="ti ti-photo text-purple-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-default-900">Foto Varian</h3>
                                <p class="text-sm text-default-600">Upload foto produk untuk varian ini</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-5">
                        @if(isset($sourceVariant))
                            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg mb-4">
                                <div class="flex items-center gap-3">
                                    <i class="ti ti-info-circle text-blue-600 text-xl"></i>
                                    <div>
                                        <p class="text-sm text-blue-800 font-medium">Mode Copy Varian</p>
                                        <p class="text-xs text-blue-600">Anda sedang menambahkan ukuran baru untuk warna <strong>{{ $sourceVariant->color_name }}</strong>. Foto akan otomatis disalin dari varian tersebut jika Anda tidak mengupload foto baru.</p>
                                        <input type="hidden" name="source_variant_id" value="{{ $sourceVariant->id }}">
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div>
                            <label class="block text-sm font-semibold text-default-700 mb-2">
                                Foto Produk <span class="text-red-500">*</span>
                            </label>
                            <input id="variant_images" name="variant_image[]" type="file"
                                class="block w-full text-sm text-default-500" accept="image/png,image/jpeg,image/jpg"
                                {{ isset($sourceVariant) ? '' : 'required' }} multiple />
                            <div id="preview" class="flex gap-2 mt-3">
                                @if(isset($sourceVariant) && $sourceVariant->variantImage)
                                    @foreach($sourceVariant->variantImage as $img)
                                        <div class="relative w-20 h-20 border border-default-200 rounded-lg overflow-hidden">
                                            <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-black/10 flex items-center justify-center">
                                                <span class="text-xs text-white bg-black/50 px-1 rounded">Existing</span>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <p class="mt-2 text-xs text-default-500">
                                <i class="ti ti-info-circle"></i>
                                Upload foto untuk varian sepatu ini (minimal 1 foto).
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end gap-3 p-6 bg-default-50 border-t border-default-200">
                    <a href="{{ route('produk.show', $product->id) }}"
                        class="px-6 py-2.5 rounded-lg bg-default-100 hover:bg-default-200 text-default-700 font-medium transition-colors duration-200 border border-default-300">

                        Batal
                    </a>
                    <button type="submit"
                        class="py-2.5 px-6 inline-flex items-center gap-2 font-medium tracking-wide border border-primary align-middle duration-300 text-sm text-center bg-primary hover:bg-primary-600 text-white rounded-lg shadow-lg shadow-primary/30 hover:shadow-xl">

                        Simpan Varian
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto-generate SKU suggestion
        document.getElementById('color_name').addEventListener('input', generateSKUSuggestion);
        document.getElementById('size_number').addEventListener('input', generateSKUSuggestion);

        function generateSKUSuggestion() {
            const color = document.getElementById('color_name').value.trim();
            const size = document.getElementById('size_number').value.trim();
            const skuField = document.getElementById('sku');

            if (color && size && !skuField.value) {
                const colorShort = color.substring(0, 3).toUpperCase();
                const productSlug = "{{ Str::slug($product->name) }}".substring(0, 6).toUpperCase();
                const suggestion = `${productSlug}-${colorShort}-${size}`;
                skuField.placeholder = `Saran: ${suggestion}`;
            }
        }

        const input = document.getElementById("variant_images");
        const preview = document.getElementById("preview");

        input.addEventListener("change", () => {
            preview.innerHTML = ""; // hapus preview lama

            [...input.files].forEach(file => {
                const img = document.createElement("img");
                img.src = URL.createObjectURL(file);
                img.className = "w-24 h-24 object-cover rounded border";
                preview.appendChild(img);
            });
        });
    </script>
@endsection
