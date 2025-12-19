<!-- Modal Tambah Varian Produk -->
<div id="modal-tambah-variant"
    class="hs-overlay w-full h-full fixed top-0 left-0 z-[80] transition-all duration-500 overflow-x-hidden overflow-y-auto hidden pointer-events-none">
    <div
        class="-translate-y-5 hs-overlay-open:translate-y-0 hs-overlay-open:opacity-100 opacity-0 ease-in-out transition-all duration-500 sm:max-w-2xl sm:w-full my-8 sm:mx-auto flex flex-col bg-white shadow-sm rounded-xl dark:bg-default-50">
        <div class="flex flex-col border border-default-200 shadow-sm rounded-lg pointer-events-auto">
            <!-- Modal Header -->
            <div class="flex justify-between items-center py-4 px-6 border-b border-default-200">
                <h3 class="text-xl font-semibold text-default-900 flex items-center gap-2">
                    <i class="ti ti-package-plus text-primary"></i>
                    Tambah Varian Produk
                </h3>
                <button type="button" class="text-default-600 hover:text-default-900 cursor-pointer transition-colors"
                    data-hs-overlay="#modal-tambah-variant">
                    <i class="ti ti-x text-2xl"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form action="{{ url('produk.variants.store', $product->id) }}" method="POST">
                @csrf
                <div class="p-6 space-y-6">
                    <!-- Product Info Alert -->
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg dark:bg-blue-900/10">
                        <div class="flex items-start gap-3">
                            <i class="ti ti-info-circle text-blue-600 text-xl flex-shrink-0 mt-0.5"></i>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-blue-900 mb-1">Menambahkan varian untuk:</p>
                                <p class="text-sm text-blue-700">{{ $product->name }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- SKU -->
                    <div>
                        <label for="sku" class="block text-sm font-semibold text-default-700 mb-2">
                            SKU <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="sku" id="sku" required
                            class="block w-full rounded-lg py-2.5 px-4 text-default-800 text-sm focus:ring-2 focus:ring-transparent border-default-200 dark:bg-default-50"
                            placeholder="Contoh: PRD-001-RED-42">
                        <p class="mt-1.5 text-xs text-default-500">
                            <i class="ti ti-info-circle"></i>
                            Kode unik untuk varian ini (harus unik)
                        </p>
                    </div>

                    <!-- Color & Size Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="color_name" class="block text-sm font-semibold text-default-700 mb-2">
                                Warna <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" name="color_name" id="color_name" required
                                    class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                    placeholder="Contoh: Merah, Biru, #FF5733">
                                <div class="absolute inset-y-0 end-0 flex items-center pe-3 pointer-events-none">
                                    <i class="ti ti-palette text-default-400"></i>
                                </div>
                            </div>
                            <p class="mt-1.5 text-xs text-default-500">Nama warna atau kode hex</p>
                        </div>

                        <div>
                            <label for="size_number" class="block text-sm font-semibold text-default-700 mb-2">
                                Ukuran <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" name="size_number" id="size_number" required min="1"
                                    class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                    placeholder="Contoh: 38, 40, 42">
                                <div class="absolute inset-y-0 end-0 flex items-center pe-3 pointer-events-none">
                                    <i class="ti ti-ruler-2 text-default-400"></i>
                                </div>
                            </div>
                            <p class="mt-1.5 text-xs text-default-500">Ukuran produk (angka)</p>
                        </div>
                    </div>

                    <!-- Pricing Section -->
                    <div class="border-t border-default-200 pt-5">
                        <h4 class="text-sm font-semibold text-default-700 mb-4 flex items-center gap-2">
                            <i class="ti ti-currency-dollar text-green-600"></i>
                            Informasi Harga
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="cost_price" class="block text-sm font-semibold text-default-700 mb-2">
                                    Harga Modal <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number" step="0.01" name="cost_price" id="cost_price" required
                                        min="0"
                                        class="block w-full rounded-lg py-2.5 px-4 text-default-800 text-sm focus:ring-2 focus:ring-transparent border-default-200 dark:bg-default-50 ps-11"
                                        placeholder="0" oninput="calculateMargin()">
                                    <div class="absolute inset-y-0 start-4 flex items-center pointer-events-none z-20">
                                        <span class="text-gray-500 text-sm">Rp</span>
                                    </div>
                                </div>
                                <p class="mt-1.5 text-xs text-default-500">Harga pembelian/produksi</p>
                            </div>

                            <div>
                                <label for="selling_price" class="block text-sm font-semibold text-default-700 mb-2">
                                    Harga Jual <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number" step="0.01" name="selling_price" id="selling_price"
                                        required min="0"
                                        class="block w-full rounded-lg py-2.5 px-4 text-default-800 text-sm focus:ring-2 focus:ring-transparent border-default-200 dark:bg-default-50 ps-11"
                                        placeholder="0" oninput="calculateMargin()">
                                    <div class="absolute inset-y-0 start-4 flex items-center pointer-events-none z-20">
                                        <span class="text-gray-500 text-sm">Rp</span>
                                    </div>
                                </div>
                                <p class="mt-1.5 text-xs text-default-500">Harga untuk dijual ke pelanggan</p>
                            </div>
                        </div>

                        <!-- Margin Display -->
                        <div id="margin-display"
                            class="mt-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg border border-green-200 hidden">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i class="ti ti-trending-up text-green-600"></i>
                                    <span class="text-sm font-semibold text-green-900">Margin Keuntungan:</span>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-green-600" id="margin-percentage">0%</p>
                                    <p class="text-xs text-green-700" id="margin-amount">Rp 0</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stock Section -->
                    <div class="border-t border-default-200 pt-5">
                        <h4 class="text-sm font-semibold text-default-700 mb-4 flex items-center gap-2">
                            <i class="ti ti-package text-orange-600"></i>
                            Stok Barang
                        </h4>
                        <div>
                            <label for="quantity" class="block text-sm font-semibold text-default-700 mb-2">
                                Jumlah Stok <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" name="quantity" id="quantity" required min="0"
                                    value="0"
                                    class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                    placeholder="0">
                                <div class="absolute inset-y-0 end-4 flex items-center pointer-events-none z-20">
                                    <span class="text-gray-500 text-sm">unit</span>
                                </div>
                            </div>
                            <p class="mt-1.5 text-xs text-default-500">Jumlah stok yang tersedia</p>
                        </div>
                    </div>

                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex items-start gap-3">
                                <i class="ti ti-alert-circle text-red-600 text-xl flex-shrink-0 mt-0.5"></i>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-red-900 mb-2">Terdapat kesalahan:</p>
                                    <ul class="list-disc pl-5 space-y-1 text-sm text-red-700">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Modal Footer -->
                <div class="flex justify-end items-center gap-x-3 py-4 px-6 border-t border-default-200 bg-default-50">
                    <button type="button"
                        class="py-2 px-5 inline-flex items-center justify-center font-medium tracking-wide border align-middle duration-500 text-sm text-center bg-primary/5 hover:bg-primary border-primary/10 hover:border-primary text-primary hover:text-white rounded-md"
                        data-hs-overlay="#modal-tambah-variant">
                        <i class="ti ti-x me-1"></i>
                        Close
                    </button>
                    <button type="submit"
                        class="py-2 px-5 inline-flex items-center justify-center font-medium tracking-wide border align-middle duration-500 text-sm text-center bg-primary hover:bg-primary-700 border-primary hover:border-primary-700 text-white rounded-md">
                        <i class="ti ti-check text-lg"></i>
                        Simpan Varian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function calculateMargin() {
        const costPrice = parseFloat(document.getElementById('cost_price').value) || 0;
        const sellingPrice = parseFloat(document.getElementById('selling_price').value) || 0;

        if (costPrice > 0 && sellingPrice > 0) {
            const margin = sellingPrice - costPrice;
            const marginPercentage = (margin / costPrice) * 100;

            document.getElementById('margin-display').classList.remove('hidden');
            document.getElementById('margin-percentage').textContent = marginPercentage.toFixed(1) + '%';
            document.getElementById('margin-amount').textContent = 'Rp ' + margin.toLocaleString('id-ID');

            // Change color based on margin
            const display = document.getElementById('margin-display');
            if (marginPercentage < 10) {
                display.className = 'mt-4 p-4 bg-gradient-to-r from-red-50 to-red-50 rounded-lg border border-red-200';
            } else if (marginPercentage < 30) {
                display.className =
                    'mt-4 p-4 bg-gradient-to-r from-yellow-50 to-yellow-50 rounded-lg border border-yellow-200';
            } else {
                display.className =
                    'mt-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg border border-green-200';
            }
        } else {
            document.getElementById('margin-display').classList.add('hidden');
        }
    }

    // Auto-generate SKU suggestion based on product name, color, and size
    document.getElementById('color_name').addEventListener('input', generateSKUSuggestion);
    document.getElementById('size_number').addEventListener('input', generateSKUSuggestion);

    function generateSKUSuggestion() {
        const color = document.getElementById('color_name').value.trim();
        const size = document.getElementById('size_number').value.trim();
        const skuField = document.getElementById('sku');

        if (color && size && !skuField.value) {
            const colorShort = color.substring(0, 3).toUpperCase();
            const productName = "{{ Str::slug($product->name) }}".substring(0, 6).toUpperCase();
            const suggestion = `${productName}-${colorShort}-${size}`;
            skuField.placeholder = `Saran: ${suggestion}`;
        }
    }
</script>
