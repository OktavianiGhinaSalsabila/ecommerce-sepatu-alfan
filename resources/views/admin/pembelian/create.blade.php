@extends('layouts.admin')
@section('content')
    <div class="p-6 space-y-6">

        @include('layouts.shared.admin-page-title', [
            'subtitle' => 'Inventory',
            'title' => 'Tambah Pembelian',
        ])

        <form action="{{ route('pembelian.store') }}" method="POST" id="form-pembelian">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column - Form -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Informasi Pembelian -->
                    <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-default-200 bg-primary-50 dark:bg-primary-900/100">
                            <h5 class="text-lg font-bold text-default-950">Informasi Pembelian</h5>
                        </div>
                        <div class="p-6 space-y-4">
                            <!-- Supplier -->
                            <div>
                                <label for="supplier_id" class="block text-sm font-semibold text-default-700 mb-2">
                                    Supplier <span class="text-red-500">*</span>
                                </label>
                                <select id="supplier_id" name="supplier_id" required
                                    class="w-full px-4 py-2.5 border border-default-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all dark:bg-default-50 @error('supplier_id') border-red-500 @enderror">
                                    <option value="">Pilih Supplier</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Invoice Number & Purchase Date -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="invoice_number" class="block text-sm font-semibold text-default-700 mb-2">
                                        No. Invoice <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="invoice_number" name="invoice_number" required
                                        value="{{ old('invoice_number', $invoiceNumber) }}"
                                        readonly
                                        class="w-full px-4 py-2.5 border border-default-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all dark:bg-default-50 @error('invoice_number') border-red-500 @enderror">
                                    @error('invoice_number')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="purchase_date" class="block text-sm font-semibold text-default-700 mb-2">
                                        Tanggal Pembelian <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" id="purchase_date" name="purchase_date" required
                                        value="{{ old('purchase_date', date('Y-m-d')) }}"
                                        class="w-full px-4 py-2.5 border border-default-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all dark:bg-default-50 @error('purchase_date') border-red-500 @enderror">
                                    @error('purchase_date')
                                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Status -->
                            <div>
                                <label for="status" class="block text-sm font-semibold text-default-700 mb-2">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <select id="status" name="status" required
                                    class="w-full px-4 py-2.5 border border-default-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all dark:bg-default-50 @error('status') border-red-500 @enderror">
                                    <option value="ordered" {{ old('status') == 'ordered' ? 'selected' : '' }}>Dipesan</option>
                                    <option value="received" {{ old('status') == 'received' ? 'selected' : '' }}>Diterima (Stok akan otomatis bertambah)</option>
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                </select>
                                @error('status')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Produk -->
                    <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                        <div class="px-6 py-4 border-b border-default-200 bg-gradient-to-r from-blue-50 to-white dark:from-blue-900/10 dark:to-default-900/10">
                            <div class="flex items-center justify-between">
                                <h5 class="text-lg font-bold text-default-950">Daftar Produk</h5>
                                <button type="button" onclick="addProductRow()"
                                    class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors text-sm font-medium">
                                    <i class="ti ti-plus"></i> Tambah Produk
                                </button>
                            </div>
                        </div>
                        <div class="p-6">
                            <div id="products-container" class="space-y-4">
                                <!-- Product rows will be added here -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden sticky top-6">
                        <div class="px-6 py-4 border-b border-default-200 bg-gradient-to-r from-green-50 to-white dark:from-green-900/10 dark:to-default-900/10">
                            <h5 class="text-lg font-bold text-default-950">Ringkasan</h5>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="space-y-3">
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-default-600">Total Item</span>
                                    <span id="total-items" class="font-semibold text-default-900">0</span>
                                </div>
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-default-600">Total Quantity</span>
                                    <span id="total-quantity" class="font-semibold text-default-900">0</span>
                                </div>
                                <div class="border-t border-default-200 pt-3 mt-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-base font-semibold text-default-700">Total Pembelian</span>
                                        <span id="total-amount" class="text-xl font-bold text-primary-600">Rp 0</span>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 space-y-2">
                                <button type="submit"
                                    class="w-full py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors font-semibold">
                                    Simpan Pembelian
                                </button>
                                <a href="{{ route('pembelian.index') }}"
                                    class="w-full py-3 bg-default-100 text-default-700 rounded-lg hover:bg-default-200 transition-colors font-semibold text-center block">
                                    Batal
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('script')
    <script>
        let productIndex = 0;
        const products = @json($products);
        console.log('Loaded products:', products);

        function addProductRow() {
            productIndex++;
            const container = document.getElementById('products-container');

            const row = document.createElement('div');
            row.className = 'product-row p-4 border border-default-200 rounded-lg bg-default-50';
            row.id = `product-row-${productIndex}`;

            row.innerHTML = `
                <div class="flex items-start gap-4">
                    <div class="flex-1 space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-default-700 mb-1">Produk</label>
                            <select name="product_ids[]" class="product-select w-full px-3 py-2 text-sm border border-default-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none dark:bg-default-50" required onchange="loadVariants(this, ${productIndex})">
                                <option value="">Pilih Produk</option>
                                ${products.map(p => `<option value="${p.id}">${p.name} - ${p.brand ? p.brand.nama_brand : ''}</option>`).join('')}
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-default-700 mb-1">Varian (Warna - Ukuran)</label>
                            <select name="variant_ids[]" id="variant-select-${productIndex}" class="variant-select w-full px-3 py-2 text-sm border border-default-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none dark:bg-default-50" required disabled>
                                <option value="">Pilih produk terlebih dahulu</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-default-700 mb-1">Jumlah</label>
                                <input type="number" name="quantities[]" min="1" class="quantity-input w-full px-3 py-2 text-sm border border-default-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none dark:bg-default-50" required oninput="calculateTotal()">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-default-700 mb-1">Harga Modal (Satuan)</label>
                                <input type="number" name="cost_prices[]" min="0" step="0.01" class="price-input w-full px-3 py-2 text-sm border border-default-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none dark:bg-default-50" required oninput="calculateTotal()">
                            </div>
                        </div>
                    </div>
                    <button type="button" onclick="removeProductRow(${productIndex})" class="mt-6 p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                        <i class="ti ti-trash text-xl"></i>
                    </button>
                </div>
            `;

            container.appendChild(row);
            calculateTotal();
        }

        function loadVariants(selectElement, rowIndex) {
            const productId = selectElement.value;
            const variantSelect = document.getElementById(`variant-select-${rowIndex}`);

            if (!productId) {
                variantSelect.innerHTML = '<option value="">Pilih produk terlebih dahulu</option>';
                variantSelect.disabled = true;
                return;
            }

            const product = products.find(p => p.id == productId);

            // Handle potential different naming conventions (camelCase vs snake_case)
            const variants = product ? (product.productVariants || product.product_variants || product.variants || []) : [];

            if (variants.length > 0) {
                variantSelect.innerHTML = '<option value="">Pilih Varian</option>';
                variants.forEach(variant => {
                    const option = document.createElement('option');
                    option.value = variant.id;
                    option.textContent = `${variant.color_name} - ${variant.size_number} (Stok: ${variant.quantity})`;
                    variantSelect.appendChild(option);
                });
                variantSelect.disabled = false;
            } else {
                variantSelect.innerHTML = '<option value="">Produk tidak memiliki varian</option>';
                variantSelect.disabled = true;
            }
        }

        function removeProductRow(index) {
            const row = document.getElementById(`product-row-${index}`);
            if (row) {
                row.remove();
                calculateTotal();
            }
        }

        function calculateTotal() {
            const quantities = document.querySelectorAll('.quantity-input');
            const prices = document.querySelectorAll('.price-input');

            let totalItems = quantities.length;
            let totalQuantity = 0;
            let totalAmount = 0;

            quantities.forEach((qtyInput, index) => {
                const qty = parseInt(qtyInput.value) || 0;
                const price = parseFloat(prices[index].value) || 0;

                totalQuantity += qty;
                totalAmount += qty * price;
            });

            document.getElementById('total-items').textContent = totalItems;
            document.getElementById('total-quantity').textContent = totalQuantity;
            document.getElementById('total-amount').textContent = 'Rp ' + totalAmount.toLocaleString('id-ID');
        }

        // Add first product row on page load
        document.addEventListener('DOMContentLoaded', function() {
            addProductRow();
        });
    </script>
@endsection
