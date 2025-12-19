@extends('layouts.admin')

@section('content')
    <div class="p-6 space-y-6">
        @include('layouts.shared.admin-page-title', ['subtitle' => 'Ulasan', 'title' => 'Detail Ulasan'])

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Review Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Review Info Card -->
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-default-200 flex justify-between items-center">
                        <h4 class="text-xl font-bold text-default-950">Ulasan</h4>
                        @php
                            $statusClass = match($ulasan->status) {
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'approved' => 'bg-green-100 text-green-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                default => 'bg-default-100 text-default-700',
                            };
                        @endphp
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusClass }}">
                            {{ ucfirst($ulasan->status) }}
                        </span>
                    </div>
                    <div class="p-6">
                        <!-- Rating -->
                        <div class="flex items-center gap-2 mb-4">
                            <div class="flex gap-0.5">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="ti ti-star-filled text-xl {{ $i <= $ulasan->rating ? 'text-yellow-400' : 'text-default-300' }}"></i>
                                @endfor
                            </div>
                            <span class="text-lg font-semibold text-default-900">{{ $ulasan->rating }}/5</span>
                        </div>

                        <!-- Title -->
                        @if($ulasan->title)
                            <h5 class="text-lg font-semibold text-default-900 mb-2">{{ $ulasan->title }}</h5>
                        @endif

                        <!-- Comment -->
                        <p class="text-default-700 mb-4">{{ $ulasan->comment ?: 'Tidak ada komentar' }}</p>

                        <!-- Photos -->
                        @if($ulasan->fotoUlasan->count() > 0)
                            <div class="border-t border-default-200 pt-4">
                                <h6 class="text-sm font-semibold text-default-700 mb-3">Foto Ulasan</h6>
                                <div class="flex flex-wrap gap-3">
                                    @foreach($ulasan->fotoUlasan as $foto)
                                        <a href="{{ asset('storage/' . $foto->photo_url) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $foto->photo_url) }}" alt="Foto Ulasan"
                                                class="w-24 h-24 object-cover rounded-lg border border-default-200 hover:opacity-75 transition-opacity">
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Date -->
                        <div class="border-t border-default-200 pt-4 mt-4">
                            <p class="text-sm text-default-500">
                                <i class="ti ti-calendar mr-1"></i>
                                Dibuat pada {{ $ulasan->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-default-200">
                        <h4 class="text-lg font-bold text-default-950">Informasi Produk</h4>
                    </div>
                    <div class="p-6">
                        @if($ulasan->produk)
                            <div class="flex items-center gap-4">
                                <div>
                                    <h5 class="font-semibold text-default-900">{{ $ulasan->produk->name }}</h5>
                                    <p class="text-sm text-default-500">{{ $ulasan->produk->kategoriProduk->nama_kategori ?? '-' }}</p>
                                </div>
                            </div>
                        @else
                            <p class="text-default-500 italic">Produk telah dihapus</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Customer & Actions -->
            <div class="space-y-6">
                <!-- Customer Info -->
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-default-200">
                        <h4 class="text-lg font-bold text-default-950">Informasi Customer</h4>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center">
                                <i class="ti ti-user text-xl text-primary"></i>
                            </div>
                            <div>
                                <h5 class="font-semibold text-default-900">{{ $ulasan->user->name }}</h5>
                                <p class="text-sm text-default-500">{{ $ulasan->user->email }}</p>
                            </div>
                        </div>
                        @if($ulasan->penjualan)
                            <div class="border-t border-default-200 pt-4">
                                <p class="text-sm text-default-600">
                                    <span class="font-medium">Invoice:</span>
                                    <a href="{{ route('penjualan.show', $ulasan->penjualan_id) }}" class="text-primary hover:underline">
                                        {{ $ulasan->penjualan->invoice_number }}
                                    </a>
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-default-200">
                        <h4 class="text-lg font-bold text-default-950">Aksi</h4>
                    </div>
                    <div class="p-6 space-y-3">
                        @if($ulasan->status == 'pending')
                            <form action="{{ route('admin.ulasan.updateStatus', $ulasan->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="w-full py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium">
                                    <i class="ti ti-check mr-1"></i> Approve Ulasan
                                </button>
                            </form>
                            <form action="{{ route('admin.ulasan.updateStatus', $ulasan->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="w-full py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium">
                                    <i class="ti ti-x mr-1"></i> Reject Ulasan
                                </button>
                            </form>
                        @elseif($ulasan->status == 'approved')
                            <form action="{{ route('admin.ulasan.updateStatus', $ulasan->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="w-full py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors font-medium">
                                    <i class="ti ti-x mr-1"></i> Reject Ulasan
                                </button>
                            </form>
                        @elseif($ulasan->status == 'rejected')
                            <form action="{{ route('admin.ulasan.updateStatus', $ulasan->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="w-full py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-medium">
                                    <i class="ti ti-check mr-1"></i> Approve Ulasan
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('admin.ulasan.destroy', $ulasan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-2.5 bg-default-100 text-red-600 rounded-lg hover:bg-red-50 transition-colors font-medium">
                                <i class="ti ti-trash mr-1"></i> Hapus Ulasan
                            </button>
                        </form>

                        <a href="{{ route('admin.ulasan.index') }}" class="block w-full py-2.5 bg-default-100 text-default-700 rounded-lg hover:bg-default-200 transition-colors font-medium text-center">
                            <i class="ti ti-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
