@extends('layouts.admin')
@section('content')
    <div class="p-6 space-y-6">

        @include('layouts.shared.admin-page-title', ['subtitle' => 'Admin', 'title' => 'Suppliers'])

        <!-- Main Table Card -->
        <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
            <!-- Card Header -->
            <div
                class="px-6 py-5 border-b border-default-200 bg-gradient-to-r from-default-50 to-white dark:from-default-100 dark:to-default-50">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h4 class="text-xl font-bold text-default-950">Daftar Supplier</h4>
                        <p class="text-sm text-default-600 mt-1">Kelola semua supplier Anda</p>
                    </div>
                    <div class="flex items-center  gap-3">
                        <!-- Add Button -->
                        <a data-hs-overlay="#modal-tambah"
                            class="relative overflow-hidden py-2.5 pe-6 ps-12 inline-flex items-center justify-center font-semibold align-middle duration-500 text-sm text-center bg-primary-600 text-white rounded-full hover:bg-primary-700">
                            <span
                                class="absolute top-1/2 -translate-y-1/2 start-0 h-full w-10 rounded-full inline-flex items-center justify-center bg-white/20 text-white me-3"><i
                                    class="ti ti-circle-plus text-xl"></i></span>
                            Add Supplier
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
                                    <span>Nama Supplier</span>
                                </div>
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <span>No. Telepon</span>
                                </div>
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <span>Alamat</span>
                                </div>
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-center text-xs font-semibold text-default-700 uppercase tracking-wider">
                                <span>Action</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-default-50 divide-y divide-default-200">
                        @forelse ($suppliers as $item)
                            <tr class="hover:bg-blue-50 dark:hover:bg-default-100 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div
                                        class="flex items-center justify-center w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 text-white to-blue-600 font-semibold text-sm">
                                        {{ $loop->iteration }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div>
                                            <p class="text-sm font-semibold text-default-900">{{ $item->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p class="text-sm text-default-700">{{ $item->phone_number ?? '-' }}</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p class="text-sm text-default-700">{{ Str::limit($item->address ?? '-', 80) }}</p>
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
                                            action="{{ route('suppliers.destroy', $item->id) }}" method="POST"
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
                            @include('admin.suppliers.edit')
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="ti ti-users text-8xl"></i>
                                        <p class="text-default-600 font-medium mb-1">Tidak ada data supplier</p>
                                        <p class="text-default-500 text-sm">Mulai dengan menambahkan supplier baru
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer (if needed later) -->
            <div class="px-6 py-4 border-t border-default-200 bg-default-50 dark:bg-default-100">
                <div class="flex flex-col md:flex-row items-center justify-center gap-4">
                    <!-- Placeholder for pagination controls -->
                </div>
            </div>
        </div>
    </div>
@endsection

@include('admin.suppliers.tambah')

@section('script')
    @vite(['resources/js/sweet-alert.js'])
@endsection
