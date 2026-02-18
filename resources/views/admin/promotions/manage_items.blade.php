@extends('layouts.admin')

@section('content')
    <div class="p-6 space-y-6">
        @include('layouts.shared.admin-page-title', [
            'subtitle' => 'Promosi',
            'title' => 'Kelola Produk Promo: ' . $promotion->name,
        ])
        
        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Form Add Product -->
            <div class="w-full lg:w-1/3">
                 <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-primary/5 to-primary/10 border-b border-default-200">
                        <h3 class="text-lg font-semibold text-default-900">Tambah Produk</h3>
                    </div>
                    
                    <form action="{{ route('admin.promotions.items.store', $promotion->id) }}" method="POST" class="p-6 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-default-700 mb-2">Pilih Varian Produk</label>
                            <select name="product_variant_id" class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50 select2">
                                <option value="">-- Pilih Produk --</option>
                                @foreach($variants as $variant)
                                    <option value="{{ $variant->id }}">
                                        {{ $variant->product->name }} - {{ $variant->color_name }} (Size {{ $variant->size_number }}) - Harga: Rp {{ number_format($variant->selling_price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-default-700 mb-2">Harga Promo</label>
                             <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-default-500 text-sm">Rp</span>
                                <input type="number" name="discount_price" class="block w-full rounded-md py-2.5 pl-10 pr-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50" required placeholder="0">
                            </div>
                            <p class="text-xs text-default-500 mt-1">Harga jual saat promo berlangsung.</p>
                        </div>

                        <button type="submit" class="w-full px-4 py-2.5 bg-primary text-white rounded-lg hover:bg-primary-600 shadow-lg shadow-primary/30 transition-all font-medium">
                            Tambahkan
                        </button>
                    </form>
                 </div>
            </div>

            <!-- List Products -->
            <div class="w-full lg:w-2/3">
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div
                        class="px-6 py-5 border-b border-default-200 bg-gradient-to-r from-default-50 to-white dark:from-default-100 dark:to-default-50 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-default-950">Daftar Produk Promo</h3>
                        <span class="inline-flex items-center justify-center bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-semibold">{{ $promotion->items->count() }} Item</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-default-200">
                             <thead class="bg-default-50 dark:bg-default-100">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase tracking-wider">
                                        Produk
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase tracking-wider">
                                        Harga Asli
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase tracking-wider">
                                        Harga Promo
                                    </th>
                                    <th scope="col"
                                        class="px-6 py-4 text-center text-xs font-semibold text-default-700 uppercase tracking-wider">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-default-50 divide-y divide-default-200">
                                @forelse($promotion->items as $item)
                                    <tr class="hover:bg-blue-50 dark:hover:bg-default-100 transition-colors duration-150">
                                        <td class="px-6 py-4">
                                            <div class="font-semibold text-default-900">{{ $item->productVariant->product->name }}</div>
                                            <div class="text-xs text-default-500 mt-0.5">{{ $item->productVariant->color_name }} - Size {{ $item->productVariant->size_number }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="line-through text-red-400 text-sm">Rp {{ number_format($item->productVariant->selling_price, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                           <span class="font-bold text-green-600 text-sm">Rp {{ number_format($item->discount_price, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <form action="{{ route('admin.promotions.items.destroy', [$promotion->id, $item->id]) }}" method="POST" onsubmit="return confirm('Hapus item ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center h-9 w-9 rounded-full bg-default-100 border border-default-200 text-default-900 transition-all duration-200 hover:border-red-500 hover:bg-red-500 hover:text-white" title="Hapus">
                                                    <i class="ti ti-trash text-lg"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-12 text-center text-default-500">
                                            <i class="ti ti-box-off text-4xl mb-2 text-default-300"></i>
                                            <p>Belum ada produk dalam promo ini.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
