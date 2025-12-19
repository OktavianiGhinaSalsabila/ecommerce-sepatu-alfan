@extends('layouts.admin')
@section('content')
    <div class="p-6 space-y-6">

        @include('layouts.shared.admin-page-title', ['subtitle' => 'Admin', 'title' => 'Brands'])

        <!-- Main Table Card -->
        <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
            <!-- Card Header -->
            <div
                class="px-6 py-5 border-b border-default-200 bg-gradient-to-r from-default-50 to-white dark:from-default-100 dark:to-default-50">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h4 class="text-xl font-bold text-default-950">Daftar Brand</h4>
                        <p class="text-sm text-default-600 mt-1">Kelola semua brand Anda</p>
                    </div>
                    <div class="flex items-center  gap-3">
                        <!-- Search -->
                        {{-- <div class="relative">
                            <input type="text" placeholder="Cari kategori..."
                                class="pl-10 pr-4 py-2 border border-default-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all w-full md:w-64">
                            <svg class="w-5 h-5 text-default-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div> --}}

                        <!-- Add Button -->
                            <a data-hs-overlay="#modal-tambah"
                                class="relative overflow-hidden py-2.5 pe-6 ps-12 inline-flex items-center justify-center font-semibold align-middle duration-500 text-sm text-center bg-primary-600 text-white rounded-full hover:bg-primary-700">
                                <span
                                    class="absolute top-1/2 -translate-y-1/2 start-0 h-full w-10 rounded-full inline-flex items-center justify-center bg-white/20 text-white me-3"><i
                                        class="ti ti-circle-plus text-xl"></i></span>
                                Add Brand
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
                                <div class="flex items-center gap-2">
                                    <span>No</span>
                                </div>
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                        </path>
                                    </svg>
                                    <span>Brand</span>
                                </div>
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1">
                                        </path>
                                    </svg>
                                    <span>Slug</span>
                                </div>
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1">
                                        </path>
                                    </svg>
                                    <span>Logo Brand</span>
                                </div>
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-center text-xs font-semibold text-default-700 uppercase tracking-wider">
                                <span>Action</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-default-50 divide-y divide-default-200">
                        @forelse ($brands as $item)
                            <tr class="hover:bg-blue-50 dark:hover:bg-default-100 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div
                                        class="flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 text-white to-blue-600 font-semibold text-sm">
                                        {{ ($brands->firstItem() ?? 0) + $loop->index }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div>
                                            <p class="text-sm font-semibold text-default-900">{{ $item->nama_brand }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-default-100 text-default-700 border border-default-200">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1">
                                            </path>
                                        </svg>
                                        {{ $item->slug }}
                                    </span>
                                </td>
                                <td>
                                    @if (!empty($item->logo_brand))
                                        <img src="{{ asset('storage/' . $item->logo_brand) }}"
                                            alt="Logo {{ $item->nama_brand }}" class="w-24 h-24 object-contain rounded">
                                    @else
                                        <span class="text-sm text-default-500">Tidak ada logo</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Edit Button -->
                                        <button data-hs-overlay="#modal-edit-{{ $item->id }}"
                                            class="inline-flex items-center justify-center h-9 w-9 rounded-full bg-default-100 border border-default-200 text-default-900 transition-all duration-200 hover:border-primary hover:bg-primary hover:text-white">
                                            <i class="ti ti-edit-circle text-lg"></i>
                                        </button>

                                        <!-- Delete Button -->
                                        <form id="delete-form-{{ $item->id }}"
                                            action="{{ route('brands.destroy', $item->id) }}" method="POST"
                                            class="inline-block mt-4">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                onclick="confirmDelete('delete-form-{{ $item->id }}')"
                                                class="inline-flex items-center justify-center h-9 w-9 rounded-full bg-default-100 border border-default-200 text-default-900 transition-all duration-200 hover:border-primary hover:bg-primary hover:text-white">
                                                <i class="ti ti-trash text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @include('admin.brands.edit')
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="ti ti-building-store text-8xl"></i>
                                        <p class="text-default-600 font-medium mb-1">Tidak ada data brand</p>
                                        <p class="text-default-500 text-sm">Mulai dengan menambahkan brand baru
                                        </p>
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
                        {{ $brands->links('vendor.pagination.simple-tailwind') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@include('admin.brands.tambah')

@section('script')
    @vite(['resources/js/sweet-alert.js'])
@endsection
