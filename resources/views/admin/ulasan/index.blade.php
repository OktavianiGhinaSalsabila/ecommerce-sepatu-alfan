@extends('layouts.admin')

@section('content')
    <div class="p-6 space-y-6">
        @include('layouts.shared.admin-page-title', ['subtitle' => 'Manajemen', 'title' => 'Ulasan Produk'])

        <!-- Filter -->
        {{-- <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 p-4">
            <form action="{{ route('admin.ulasan.index') }}" method="GET" class="flex flex-wrap gap-4">
                <div>
                    <select name="status" class="px-4 py-2 border border-default-200 rounded-lg text-sm focus:ring-primary focus:border-primary">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div>
                    <select name="rating" class="px-4 py-2 border border-default-200 rounded-lg text-sm focus:ring-primary focus:border-primary">
                        <option value="">Semua Rating</option>
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>{{ $i }} Bintang</option>
                        @endfor
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-600 transition-colors">
                    <i class="ti ti-filter mr-1"></i> Filter
                </button>
                <a href="{{ route('admin.ulasan.index') }}" class="px-4 py-2 bg-default-100 text-default-700 rounded-lg hover:bg-default-200 transition-colors">
                    Reset
                </a>
            </form>
        </div> --}}

        <!-- Table -->
        <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-default-200 bg-gradient-to-r from-default-50 to-white dark:from-default-100 dark:to-default-50">
                <h4 class="text-xl font-bold text-default-950">Daftar Ulasan</h4>
                <p class="text-sm text-default-600 mt-1">Kelola ulasan produk dari pelanggan</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-default-200">
                    <thead class="bg-default-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase">Produk</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase">Customer</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-default-700 uppercase">Rating</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase">Komentar</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-default-700 uppercase">Status</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-default-700 uppercase">Tanggal</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-default-700 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-default-50 divide-y divide-default-200">
                        @forelse ($ulasans as $ulasan)
                            <tr class="hover:bg-default-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div>
                                            <p class="text-sm font-semibold text-default-900">{{ $ulasan->produk->name ?? 'Produk Dihapus' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-medium text-default-900">{{ $ulasan->user->name }}</p>
                                    <p class="text-xs text-default-500">{{ $ulasan->user->email }}</p>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="ti ti-star-filled text-sm {{ $i <= $ulasan->rating ? 'text-yellow-400' : 'text-default-300' }}"></i>
                                        @endfor
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-default-700 line-clamp-2">{{ Str::limit($ulasan->comment, 50) }}</p>
                                    @if($ulasan->fotoUlasan->count() > 0)
                                        <span class="text-xs text-primary">{{ $ulasan->fotoUlasan->count() }} foto</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $statusClass = match($ulasan->status) {
                                            'pending' => 'bg-yellow-100 text-yellow-700',
                                            'approved' => 'bg-green-100 text-green-700',
                                            'rejected' => 'bg-red-100 text-red-700',
                                            default => 'bg-default-100 text-default-700',
                                        };
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusClass }}">
                                        {{ ucfirst($ulasan->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-sm text-default-600">
                                    {{ $ulasan->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.ulasan.show', $ulasan->id) }}"
                                            class="p-2 text-primary hover:bg-primary/10 rounded-lg transition-colors"
                                            title="Lihat Detail">
                                            <i class="ti ti-alert-circle"></i>
                                        </a>
                                        @if($ulasan->status == 'pending')
                                            <form action="{{ route('admin.ulasan.updateStatus', $ulasan->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="p-2 text-green-600 hover:bg-green-100 rounded-lg transition-colors" title="Approve">
                                                    <i class="ti ti-check"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.ulasan.updateStatus', $ulasan->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors" title="Reject">
                                                    <i class="ti ti-x"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.ulasan.destroy', $ulasan->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-colors" title="Hapus">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12">
                                    <div class="flex flex-col items-center justify-center text-center">
                                        <div class="bg-default-100 p-4 rounded-full mb-3">
                                            <i class="ti ti-message-off text-3xl text-default-400"></i>
                                        </div>
                                        <h5 class="text-lg font-medium text-default-900">Belum ada ulasan</h5>
                                        <p class="text-sm text-default-500 mt-1">Data ulasan akan muncul di sini</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-default-200 bg-default-50">
                {{ $ulasans->links('vendor.pagination.simple-tailwind') }}
            </div>
        </div>
    </div>
@endsection
