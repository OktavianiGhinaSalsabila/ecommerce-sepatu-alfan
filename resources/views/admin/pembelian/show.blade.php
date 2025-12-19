@extends('layouts.admin')
@section('content')
    <div class="p-6 space-y-6">

        @include('layouts.shared.admin-page-title', [
            'subtitle' => 'Inventory',
            'title' => 'Detail Pembelian',
        ])

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Informasi Pembelian -->
                <div
                    class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-default-200 bg-primary-50 dark:from-primary-900/10">
                        <div class="flex items-center justify-between">
                            <h5 class="text-lg font-bold text-default-950">Informasi Pembelian</h5>
                            <span class="text-sm text-default-600">{{ $pembelian->invoice_number }}</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-medium text-default-500 mb-1">Supplier</label>
                                <p class="text-sm font-semibold text-default-900">{{ $pembelian->supplier->name }}</p>
                                @if ($pembelian->supplier->phone_number)
                                    <p class="text-xs text-default-600">{{ $pembelian->supplier->phone_number }}</p>
                                @endif
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-default-500 mb-1">Tanggal Pembelian</label>
                                <p class="text-sm font-semibold text-default-900">
                                    {{ \Carbon\Carbon::parse($pembelian->purchase_date)->format('d M Y') }}
                                </p>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-default-500 mb-1">Status</label>
                                @if ($pembelian->status === 'received')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-green-100 text-green-700 border border-green-200">
                                        <i class="ti ti-check"></i> Diterima
                                    </span>
                                @elseif($pembelian->status === 'ordered')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700 border border-blue-200">
                                        <i class="ti ti-clock"></i> Dipesan
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700 border border-yellow-200">
                                        <i class="ti ti-hourglass"></i> Pending
                                    </span>
                                @endif
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-default-500 mb-1">Dibuat Pada</label>
                                <p class="text-sm text-default-900">{{ $pembelian->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Produk -->
                <div
                    class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-default-200 bg-gradient-to-r from-blue-50 to-white dark:from-blue-900/10 dark:to-default-900/10">
                        <h5 class="text-lg font-bold text-default-950">Daftar Produk</h5>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-default-200">
                            <thead class="bg-default-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-default-700 uppercase">
                                        Produk
                                    </th>
                                    <th class="px-6 py-3 text-center text-xs font-semibold text-default-700 uppercase">
                                        Varian
                                    </th>
                                    <th class="px-6 py-3 text-center text-xs font-semibold text-default-700 uppercase">
                                        Qty
                                    </th>
                                    <th class="px-6 py-3 text-center text-xs font-semibold text-default-700 uppercase">
                                        Stok Saat Ini
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold text-default-700 uppercase">
                                        Harga
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold text-default-700 uppercase">
                                        Subtotal
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-default-200">
                                @foreach ($pembelian->details as $detail)
                                    <tr class="hover:bg-default-50">
                                        <td class="px-6 py-4">
                                            <div>
                                                <p class="text-sm font-semibold text-default-900">
                                                    {{ $detail->productVariant->product->name }}
                                                </p>
                                                <p class="text-xs text-default-600">
                                                    {{ $detail->productVariant->product->brand->nama_brand }}
                                                </p>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if ($detail->productVariant)
                                                <span
                                                    class="inline-flex items-center gap-1 px-2 py-1 rounded text-xs font-medium bg-default-100 text-default-700">
                                                    {{ $detail->productVariant->color_name }} - {{ $detail->productVariant->size_number }}
                                                </span>
                                            @else
                                                <span class="text-xs text-default-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="text-sm font-semibold text-default-900">
                                                {{ $detail->quantity }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="text-sm font-semibold text-default-900">
                                                {{ $detail->productVariant->quantity ?? 0 }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span class="text-sm text-default-700">
                                                Rp {{ number_format($detail->cost_price, 0, ',', '.') }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span class="text-sm font-semibold text-default-900">
                                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-default-50">
                                <tr>
                                    <td colspan="5" class="px-6 py-4 text-right">
                                        <span class="text-base font-bold text-default-900">Total Pembelian:</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="text-lg font-bold text-primary-600">
                                            Rp {{ number_format($pembelian->total_amount, 0, ',', '.') }}
                                        </span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Column - Actions -->
            <div class="lg:col-span-1">
                <div
                    class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden sticky top-6">
                    <div class="px-6 py-4 border-b border-default-200 bg-gradient-to-r from-green-50 to-white dark:from-green-900/10 dark:to-default-900/10">
                        <h5 class="text-lg font-bold text-default-950">Aksi</h5>
                    </div>
                    <div class="p-6 space-y-4">
                        <!-- Update Status -->
                        @if ($pembelian->status !== 'received')
                            <div>
                                <label class="block text-sm font-semibold text-default-700 mb-2">Update Status</label>
                                <form action="{{ route('pembelian.updateStatus', $pembelian->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" required
                                        class="w-full px-4 py-2.5 border border-default-300 rounded-lg focus:ring-2 focus:ring-primary-500 mb-3 dark:bg-default-50">
                                        <option value="ordered" {{ $pembelian->status == 'ordered' ? 'selected' : '' }}>
                                            Dipesan</option>
                                        <option value="received" {{ $pembelian->status == 'received' ? 'selected' : '' }}>
                                            Diterima</option>
                                        <option value="pending" {{ $pembelian->status == 'pending' ? 'selected' : '' }}>
                                            Pending</option>
                                    </select>
                                    <button type="submit"
                                        class="w-full py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors font-semibold text-sm">
                                        <i class="ti ti-check"></i> Update Status
                                    </button>
                                </form>
                                @if ($pembelian->status !== 'received')
                                    <p class="mt-2 text-xs text-orange-600">
                                        <i class="ti ti-alert-circle"></i>
                                        Stok akan otomatis bertambah jika status diubah ke "Diterima"
                                    </p>
                                @endif
                            </div>
                        @else
                            <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                                <p class="text-sm text-green-700">
                                    <i class="ti ti-check-circle"></i>
                                    Pembelian sudah diterima. Stok sudah diupdate.
                                </p>
                            </div>
                        @endif

                        <div class="border-t border-default-200 pt-4 space-y-2">
                            <a href="{{ route('pembelian.index') }}"
                                class="w-full py-2.5 bg-default-100 text-default-700 rounded-lg hover:bg-default-200 transition-colors font-semibold text-sm text-center block">
                                <i class="ti ti-arrow-left"></i> Kembali
                            </a>

                            @if ($pembelian->status !== 'received')
                                <form id="delete-form" action="{{ route('pembelian.destroy', $pembelian->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('delete-form')"
                                        class="w-full py-2.5 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors font-semibold text-sm dark:bg-red-50">
                                        <i class="ti ti-trash"></i> Hapus Pembelian
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    @vite(['resources/js/sweet-alert.js'])
@endsection
