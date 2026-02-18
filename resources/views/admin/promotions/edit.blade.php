@extends('layouts.admin')

@section('content')
    <div class="p-6 space-y-6">
        @include('layouts.shared.admin-page-title', [
            'subtitle' => 'Promosi',
            'title' => 'Edit Promo',
        ])
        
        <div class="bg-white dark:bg-default-50 rounded-xl overflow-hidden">
            <form action="{{ route('admin.promotions.update', $promotion->id) }}" method="POST" enctype="multipart/form-data" id="promotionForm">
                @csrf
                @method('PUT')
                
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg shadow-sm m-6">
                        <div class="flex items-start">
                             <svg class="w-5 h-5 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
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

                <!-- Detail Promo -->
                <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden mb-6 m-6">
                    <div class="px-6 py-4 bg-gradient-to-r from-primary/5 to-primary/10 border-b border-default-200">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                                <i class="ti ti-ticket text-primary text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-default-900">Detail Promosi</h3>
                                <p class="text-sm text-default-600">Edit informasi mengenai promo</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-default-700 mb-2">Nama Promo <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ $promotion->name }}" class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50" required placeholder="Contoh: Flash Sale 12.12">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-default-700 mb-2">Deskripsi</label>
                            <textarea name="description" rows="3" class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50" placeholder="Deskripsi singkat promo (opsional)">{{ $promotion->description }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-default-700 mb-2">Tanggal Mulai <span class="text-red-500">*</span></label>
                                <input type="datetime-local" name="start_date" value="{{ $promotion->start_date->format('Y-m-d\TH:i') }}" class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-default-700 mb-2">Tanggal Selesai <span class="text-red-500">*</span></label>
                                <input type="datetime-local" name="end_date" value="{{ $promotion->end_date->format('Y-m-d\TH:i') }}" class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-default-700 mb-2">Banner Promo (Opsional)</label>
                            @if($promotion->banner_path)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $promotion->banner_path) }}" alt="Banner" class="h-32 w-auto object-cover rounded-md border border-default-200">
                                </div>
                            @endif
                            <input type="file" name="banner_image" class="block w-full text-sm text-default-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 mb-2 border border-default-200 rounded-md">
                            <p class="text-xs text-default-500">Gambar untuk banner promo di halaman depan. Ukuran rekomendasi: 1200x400px.</p>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" id="is_active" {{ $promotion->is_active ? 'checked' : '' }} class="rounded border-default-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
                            <label for="is_active" class="ml-2 block text-sm font-medium text-default-900">Aktifkan Promo</label>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end gap-3 px-6 pb-6">
                    <a href="{{ route('admin.promotions.index') }}" class="px-6 py-2.5 rounded-lg bg-default-100 hover:bg-default-200 text-default-700 font-medium transition-colors duration-200 border border-default-300">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-primary hover:bg-primary/90 text-white font-medium transition-all duration-200 shadow-lg shadow-primary/30 hover:shadow-xl hover:shadow-primary/40">
                        Update Promo
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
