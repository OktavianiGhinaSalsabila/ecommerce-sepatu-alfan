@extends('layouts.admin')

@section('content')
    <div class="p-6 space-y-6">
        @include('layouts.shared.admin-page-title', ['subtitle' => 'Penjualan', 'title' => 'Detail Penjualan'])

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Order Details & Items -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Order Info Card -->
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-default-200 flex justify-between items-center">
                        <h4 class="text-xl font-bold text-default-950">Order #{{ $penjualan->invoice_number }}</h4>
                        <span class="px-3 py-1 rounded-full text-xs font-medium
                            @if($penjualan->status == 'pending') bg-yellow-100 text-yellow-700
                            @elseif($penjualan->status == 'processing') bg-blue-100 text-blue-700
                            @elseif($penjualan->status == 'shipped') bg-indigo-100 text-indigo-700
                            @elseif($penjualan->status == 'completed') bg-green-100 text-green-700
                            @elseif($penjualan->status == 'cancelled') bg-red-100 text-red-700
                            @endif">
                            {{ ucfirst($penjualan->status) }}
                        </span>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-default-500">Tanggal Order</p>
                            <p class="text-base font-medium text-default-900">{{ $penjualan->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-default-500">Customer</p>
                            <p class="text-base font-medium text-default-900">{{ $penjualan->user->name }}</p>
                            <p class="text-sm text-default-600">{{ $penjualan->user->email }}</p>
                        </div>
                    </div>
                </div>

                <!-- Items Card -->
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-default-200">
                        <h4 class="text-lg font-bold text-default-950">Item Pembelian</h4>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-default-200">
                            <thead class="bg-default-50 dark:bg-default-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-default-700 uppercase">Produk</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-default-700 uppercase">Harga</th>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-default-700 uppercase">Qty</th>
                                    <th class="px-6 py-3 text-right text-xs font-semibold text-default-700 uppercase">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-default-200">
                                @foreach($penjualan->details as $detail)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $detail->productVariant->variantImage->first() ? asset('storage/' . $detail->productVariant->variantImage->first()->image_path) : asset('images/no-image.png') }}"
                                                 class="h-12 w-12 object-cover rounded" alt="Product Image">
                                            <div>
                                                <p class="text-sm font-medium text-default-900">{{ $detail->productVariant->product->name }}</p>
                                                <p class="text-xs text-default-500">{{ $detail->productVariant->color_name }} - {{ $detail->productVariant->size_number }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-default-700">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-sm text-default-700">{{ $detail->quantity }}</td>
                                    <td class="px-6 py-4 text-right text-sm font-medium text-default-900">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Column: Status, Address, Summary -->
            <div class="space-y-6">
                <!-- Payment Proof Card -->
                @if($penjualan->payment)
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-default-200">
                        <h4 class="text-lg font-bold text-default-950">Bukti Pembayaran</h4>
                    </div>
                    <div class="p-6">
                        <div class="mb-4">
                            <p class="text-sm text-default-500">Metode</p>
                            <p class="font-medium text-default-900">{{ $penjualan->payment->payment_method }}</p>
                        </div>
                        <div class="mb-4">
                            <p class="text-sm text-default-500">Tanggal Upload</p>
                            <p class="font-medium text-default-900">{{ $penjualan->payment->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-default-500 mb-2">Foto Bukti</p>
                            <a href="{{ asset('storage/' . $penjualan->payment->proof_image) }}" target="_blank">
                                <img src="{{ asset('storage/' . $penjualan->payment->proof_image) }}" class="w-full rounded-lg border border-default-200 hover:opacity-90 transition-opacity" alt="Bukti Pembayaran">
                            </a>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Update Status Card -->
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-default-200">
                        <h4 class="text-lg font-bold text-default-950">Update Status</h4>
                    </div>
                    <div class="p-6">
                        @if($penjualan->status == 'completed')
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-default-700 mb-2">Status Pesanan</label>
                                <div class="w-full rounded-lg border border-default-200 bg-green-50 px-4 py-2.5 text-green-700 dark:bg-default-50">
                                    Completed
                                </div>
                                <p class="mt-2 text-xs text-default-500">Status pesanan telah selesai dan tidak dapat diubah lagi.</p>
                            </div>

                        @elseif($penjualan->status == 'cancelled')
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-default-700 mb-2">Status Pesanan</label>
                                <div class="w-full rounded-lg border border-default-200 bg-red-50 px-4 py-2.5 text-red-700 dark:bg-default-50">
                                    Cancelled
                                </div>
                                <p class="mt-2 text-xs text-default-500">Alasan pembatalan: {{ $penjualan->alasan }}</p>
                            </div>
                        @else
                        <form action="{{ route('penjualan.updateStatus', $penjualan->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label for="status" class="block text-sm font-medium text-default-700 mb-2">Status Pesanan</label>
                                <select name="status" id="status" class="w-full rounded-lg border-default-200 focus:ring-primary focus:border-primary dark:bg-default-50" onchange="toggleCancellationNote(this.value)">
                                    <option value="pending" {{ $penjualan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $penjualan->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $penjualan->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="cancelled" {{ $penjualan->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>

                            <div class="mb-4 {{ $penjualan->status == 'cancelled' ? '' : 'hidden' }}" id="cancellation-note-container">
                                <label for="alasan" class="block text-sm font-medium text-default-700 mb-2">Alasan Pembatalan <span class="text-red-500">*</span></label>
                                <textarea name="alasan" id="alasan" rows="3" class="w-full rounded-lg border-default-200 focus:ring-primary focus:border-primary dark:bg-default-50" placeholder="Masukkan alasan pembatalan...">{{ $penjualan->alasan }}</textarea>
                            </div>

                            <button type="submit" class="w-full py-2 px-4 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors font-medium">
                                Update Status
                            </button>
                        </form>
                        @endif
                    </div>
                </div>

                <script>
                    function toggleCancellationNote(status) {
                        const container = document.getElementById('cancellation-note-container');
                        if (status === 'cancelled') {
                            container.classList.remove('hidden');
                            document.getElementById('alasan').required = true;
                        } else {
                            container.classList.add('hidden');
                            document.getElementById('alasan').required = false;
                        }
                    }
                </script>

                <!-- Shipping Address Card -->
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-default-200">
                        <h4 class="text-lg font-bold text-default-950">Alamat Pengiriman</h4>
                    </div>
                    <div class="p-6">
                        @if($penjualan->address)
                            <p class="font-medium text-default-900">{{ $penjualan->address->recipient_name }} ({{ $penjualan->address->label }})</p>
                            <p class="text-sm text-default-600 mt-1">{{ $penjualan->address->recipient_phone }}</p>
                            <p class="text-sm text-default-600 mt-2">{{ $penjualan->address->address_line }}</p>
                            <p class="text-sm text-default-600">{{ $penjualan->address->city }}, {{ $penjualan->address->province }} {{ $penjualan->address->postal_code }}</p>
                        @else
                            <p class="text-sm text-default-500 italic">Alamat tidak tersedia</p>
                        @endif
                    </div>
                </div>

                <!-- Order Summary Card -->
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-default-200">
                        <h4 class="text-lg font-bold text-default-950">Ringkasan Pembayaran</h4>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-default-600">Subtotal</span>
                            <span class="font-medium text-default-900">Rp {{ number_format($penjualan->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-default-600">Ongkos Kirim</span>
                            <span class="font-medium text-default-900">Rp {{ number_format($penjualan->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-3 border-t border-default-200 flex justify-between text-base">
                            <span class="font-bold text-default-900">Total</span>
                            <span class="font-bold text-primary-600">Rp {{ number_format($penjualan->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
