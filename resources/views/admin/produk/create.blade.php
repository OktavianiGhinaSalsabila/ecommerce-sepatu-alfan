@extends('layouts.admin')

@section('content')
    <div class="p-6 space-y-6">
        @include('layouts.shared.admin-page-title', ['subtitle' => 'Admin', 'title' => 'Tambah Produk'])

        <div class="bg-white dark:bg-default-50 rounded-xl overflow-hidden">
            <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
                @csrf

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg shadow-sm">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                    clip-rule="evenodd" />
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

                <!-- Informasi Dasar -->
                <div
                    class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden mb-6">
                    <div class="px-6 py-4 bg-gradient-to-r from-primary/5 to-primary/10 border-b border-default-200">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                                <i class="ti ti-package text-primary text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-default-900">Informasi Dasar</h3>
                                <p class="text-sm text-default-600">Data identitas dan informasi utama produk</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-default-700 mb-2">
                                    Nama Produk <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                    class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                    placeholder="Masukkan nama produk">
                            </div>

                            <div>
                                <label for="brand_id" class="block text-sm font-semibold text-default-700 mb-2">
                                    Brand <span class="text-red-500">*</span>
                                </label>
                                <select name="brand_id" id="brand_id" required
                                    class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                    data-trigger placeholder="Pilih brand produk">
                                    <option value="">-- Pilih Brand --</option>
                                    @if (isset($brand) && is_iterable($brand))
                                        @foreach ($brand as $id => $label)
                                            <option value="{{ $id }}"
                                                {{ old('brand_id') == $id ? 'selected' : '' }}>{{ $label }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label for="category_id" class="block text-sm font-semibold text-default-700 mb-2">
                                    Kategori <span class="text-red-500">*</span>
                                </label>
                                <select name="category_id" id="category_id" required
                                    class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                    data-trigger placeholder="Pilih kategori produk">
                                    <option value="">-- Pilih Kategori --</option>
                                    @if (isset($kategori) && is_iterable($kategori))
                                        @foreach ($kategori as $id => $label)
                                            <option value="{{ $id }}"
                                                {{ old('category_id') == $id ? 'selected' : '' }}>{{ $label }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div>
                                <label for="gender" class="block text-sm font-semibold text-default-700 mb-2">
                                    Gender
                                </label>
                                <select name="gender" id="gender"
                                    class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                    data-trigger>
                                    <option value="">-- Pilih Gender --</option>
                                    <option value="Pria" {{ old('gender') == 'Pria' ? 'selected' : '' }}>Pria</option>
                                    <option value="Wanita" {{ old('gender') == 'Wanita' ? 'selected' : '' }}>Wanita
                                    </option>
                                    <option value="Unisex" {{ old('gender') == 'Unisex' ? 'selected' : '' }}>Unisex
                                    </option>
                                </select>
                                <p class="mt-1.5 text-xs text-default-500">Opsional: pilih target gender produk</p>
                            </div>
                        </div>


                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="mb-4">
                                <label for="logo" class="block text-sm font-medium text-default-700 mb-2">Foto
                                    Produk</label>
                                <input type="file" name="foto_produk" id="logo"
                                    class="block w-full px-3 py-2 border border-default-300 rounded-md shadow-sm placeholder-default-400 focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary sm:text-sm"
                                    placeholder="Masukkan deskripsi brand"></input>
                            </div>
                        </div>

                        <div>
                            <label for="description"
                                class="block text-sm font-semibold text-default-700 mb-2">Deskripsi</label>
                            <div id="editor" class="h-36 mb-2">
                                <h3>Your text goes here</h3>
                            </div>
                            <input type="hidden" name="description" id="hiddenDescription">

                            <p class="mt-1.5 text-xs text-default-500">Deskripsi lengkap akan membantu pelanggan memahami
                                produk</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end gap-3">
                    <a href="{{ route('produk.index') }}"
                        class="px-6 py-2.5 rounded-lg bg-default-100 hover:bg-default-200 text-default-700 font-medium transition-colors duration-200 border border-default-300">

                        Batal
                        </span>
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-lg bg-primary hover:bg-primary/90 text-white font-medium transition-all duration-200 shadow-lg shadow-primary/30 hover:shadow-xl hover:shadow-primary/40">

                        Simpan Produk
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    @vite(['resources/js/ui-form-select.js', 'resources/js/admin-product-add.js'])
@endsection
