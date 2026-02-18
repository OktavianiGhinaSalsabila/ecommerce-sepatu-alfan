@extends('layouts.admin')
@section('content')
    <div class="p-6 space-y-6">

        @include('layouts.shared.admin-page-title', ['subtitle' => 'Inventory', 'title' => 'Pembelian / Restock'])

        <!-- Main Table Card -->
        <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
            <!-- Card Header -->
            <div
                class="px-6 py-5 border-b border-default-200 bg-gradient-to-r from-default-50 to-white dark:from-default-100 dark:to-default-50">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h4 class="text-xl font-bold text-default-950">Daftar Pembelian</h4>
                        <p class="text-sm text-default-600 mt-1">Kelola pembelian dan restock produk</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('pembelian.create') }}"
                            class="relative overflow-hidden py-2.5 pe-6 ps-12 inline-flex items-center justify-center font-semibold align-middle duration-500 text-sm text-center bg-primary-600 text-white rounded-full hover:bg-primary-700">
                            <span
                                class="absolute top-1/2 -translate-y-1/2 start-0 h-full w-10 rounded-full inline-flex items-center justify-center bg-white/20 text-white me-3">
                                <i class="ti ti-plus text-xl"></i>
                            </span>
                            Tambah Pembelian
                        </a>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-default-200">
                    <thead class="bg-default-50 dark:bg-default-100">
                        <tr>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase tracking-wider">
                                No Invoice
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase tracking-wider">
                                Supplier
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase tracking-wider">
                                Tanggal
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-right text-xs font-semibold text-default-700 uppercase tracking-wider">
                                Total
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-center text-xs font-semibold text-default-700 uppercase tracking-wider">
                                Status
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-center text-xs font-semibold text-default-700 uppercase tracking-wider">
                                Action
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-default-50 divide-y divide-default-200">
                        @forelse ($pembelians as $item)
                            <tr class="hover:bg-blue-50 dark:hover:bg-default-100 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <i class="ti ti-receipt text-xl text-primary-600"></i>
                                        <div>
                                            <p class="text-sm font-semibold text-default-900">{{ $item->invoice_number }}
                                            </p>
                                            <p class="text-xs text-default-500">{{ $item->created_at->format('d M Y H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <i class="ti ti-building-store text-lg text-default-500"></i>
                                        <span class="text-sm text-default-700">{{ $item->supplier->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-default-700">
                                        {{ \Carbon\Carbon::parse($item->purchase_date)->format('d M Y') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <span class="text-sm font-semibold text-default-900">
                                        Rp {{ number_format($item->total_amount, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if ($item->status === 'received')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-green-100 text-green-700 border border-green-200">
                                            <i class="ti ti-check"></i>
                                            Diterima
                                        </span>
                                    @elseif($item->status === 'ordered')
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700 border border-blue-200">
                                            <i class="ti ti-clock"></i>
                                            Dipesan
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700 border border-yellow-200">
                                            <i class="ti ti-hourglass"></i>
                                            Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Detail Button -->
                                        <a href="{{ route('pembelian.show', $item->id) }}"
                                            class="inline-flex items-center justify-center h-9 w-9 rounded-full bg-default-100 border border-default-200 text-default-900 transition-all duration-200 hover:border-primary hover:bg-primary hover:text-white"
                                            title="Detail">
                                            <i class="ti ti-alert-circle text-lg"></i>
                                        </a>

                                        <!-- Delete Button (only if not received) -->
                                        @if ($item->status !== 'received')
                                            <form id="delete-pembelian-{{ $item->id }}"
                                                action="{{ route('pembelian.destroy', $item->id) }}" method="POST"
                                                class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                    onclick="confirmDelete('delete-pembelian-{{ $item->id }}')"
                                                    class="inline-flex items-center justify-center h-9 w-9 rounded-full bg-default-100 border border-default-200 text-default-900 transition-all duration-200 hover:border-red-500 hover:bg-red-500 hover:text-white"
                                                    title="Hapus">
                                                    <i class="ti ti-trash text-lg"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="ti ti-shopping-cart-x text-8xl text-default-300"></i>
                                        <p class="text-default-600 font-medium mb-1 mt-4">Tidak ada data pembelian</p>
                                        <p class="text-default-500 text-sm">Mulai dengan menambahkan pembelian baru</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            <div class="px-6 py-4 border-t border-default-200 bg-default-50 dark:bg-default-100">
                <div class="flex flex-col md:flex-row items-center justify-center gap-4">
                    <div>
                        {{ $pembelians->links('vendor.pagination.simple-tailwind') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    @vite(['resources/js/sweet-alert.js'])
@endsection
