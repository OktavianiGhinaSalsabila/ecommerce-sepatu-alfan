@extends('layouts.admin')

@section('content')
    <div class="p-6 space-y-6">
        @include('layouts.shared.admin-page-title', ['subtitle' => 'Pelanggan', 'title' => 'Detail Pelanggan'])

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Profile Card -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="p-6 text-center border-b border-default-200">
                        @if($pelanggan->avatar)
                            <img src="{{ asset('storage/' . $pelanggan->avatar) }}" alt="{{ $pelanggan->name }}" class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-default-100">
                        @else
                            <div class="w-32 h-32 rounded-full mx-auto bg-default-100 flex items-center justify-center text-default-500 text-4xl font-bold border-4 border-default-100">
                                {{ strtoupper(substr($pelanggan->name, 0, 1)) }}
                            </div>
                        @endif
                        <h3 class="mt-4 text-xl font-bold text-default-900">{{ $pelanggan->name }}</h3>
                        <p class="text-default-500">{{ $pelanggan->email }}</p>
                        <span class="inline-block mt-2 px-3 py-1 text-xs font-medium rounded-full bg-primary/10 text-primary">
                            Pelanggan
                        </span>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="text-xs text-default-500 uppercase font-semibold">No. Telepon</label>
                            <p class="text-default-900">{{ $pelanggan->phone_number ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="text-xs text-default-500 uppercase font-semibold">Bergabung Sejak</label>
                            <p class="text-default-900">{{ $pelanggan->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Details Tabs -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Alamat Section -->
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-default-200 bg-default-50 dark:bg-default-100">
                        <h4 class="text-lg font-bold text-default-900">Daftar Alamat</h4>
                    </div>
                    <div class="p-6">
                        @if($pelanggan->alamat->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($pelanggan->alamat as $alamat)
                                    <div class="border border-default-200 rounded-lg p-4 relative {{ $alamat->is_primary ? 'border-primary ring-1 ring-primary' : '' }}">
                                        @if($alamat->is_primary)
                                            <span class="px-2 py-0.5 text-xs bg-primary text-white rounded">Utama</span>
                                        @endif
                                        <h5 class="font-bold text-default-900 mb-1">{{ $alamat->label }}</h5>
                                        <p class="text-sm text-default-600 font-medium">{{ $alamat->recipient_name }} ({{ $alamat->recipient_phone }})</p>
                                        <p class="text-sm text-default-500 mt-2">{{ $alamat->address_line }}</p>
                                        <p class="text-sm text-default-500">{{ $alamat->city }}, {{ $alamat->province }} {{ $alamat->postal_code }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-default-500">
                                <i class="ti ti-map-pin-off text-4xl mb-2"></i>
                                <p>Belum ada alamat tersimpan.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Riwayat Pesanan Section -->
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-default-200 bg-default-50 dark:bg-default-100">
                        <h4 class="text-lg font-bold text-default-900">Riwayat Pesanan Terakhir</h4>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-default-200">
                            <thead class="bg-default-50 dark:bg-default-100">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-default-500 uppercase tracking-wider">Invoice</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-default-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-default-500 uppercase tracking-wider">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-default-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-default-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-default-50 divide-y divide-default-200">
                                @forelse($pelanggan->penjualan()->latest()->take(5)->get() as $order)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-primary">
                                            {{ $order->invoice_number }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-default-500">
                                            {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-default-900 font-semibold">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $statusColor = match($order->status) {
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'paid' => 'bg-blue-100 text-blue-800',
                                                    'processing' => 'bg-indigo-100 text-indigo-800',
                                                    'shipped' => 'bg-purple-100 text-purple-800',
                                                    'completed' => 'bg-green-100 text-green-800',
                                                    'cancelled' => 'bg-red-100 text-red-800',
                                                    default => 'bg-gray-100 text-gray-800'
                                                };
                                            @endphp
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColor }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('penjualan.show', $order->id) }}" class="text-primary hover:text-primary-700">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-default-500">
                                            Belum ada riwayat pesanan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($pelanggan->penjualan()->count() > 5)
                        <div class="px-6 py-4 border-t border-default-200 text-center">
                            <a href="#" class="text-sm text-primary hover:underline">Lihat Semua Pesanan</a>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection
