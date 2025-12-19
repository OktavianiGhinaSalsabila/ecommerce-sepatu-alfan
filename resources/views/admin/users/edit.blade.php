@extends('layouts.admin')

@section('content')
    <div class="p-6 space-y-6">
        @include('layouts.shared.admin-page-title', ['subtitle' => 'Manajemen User', 'title' => 'Edit Admin'])

        <div class="max-w-2xl mx-auto">
            <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-default-200 bg-default-50 dark:bg-default-100">
                    <h4 class="text-lg font-bold text-default-900">Form Edit Admin</h4>
                </div>
                <div class="p-6">
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-default-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="name" id="name" class="w-full rounded-lg border-default-200 focus:border-primary focus:ring-primary dark:bg-default-50" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-default-700 mb-1">Email</label>
                                <input type="email" name="email" id="email" class="w-full rounded-lg border-default-200 focus:border-primary focus:ring-primary dark:bg-default-50" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="pt-4 border-t border-default-200">
                                <h5 class="text-sm font-bold text-default-900 mb-3">Ubah Password (Opsional)</h5>
                                <p class="text-xs text-default-500 mb-4">Kosongkan jika tidak ingin mengubah password.</p>

                                <div class="space-y-4">
                                    <div>
                                        <label for="password" class="block text-sm font-medium text-default-700 mb-1">Password Baru</label>
                                        <input type="password" name="password" id="password" class="w-full rounded-lg border-default-200 focus:border-primary focus:ring-primary dark:bg-default-50">
                                        @error('password')
                                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="password_confirmation" class="block text-sm font-medium text-default-700 mb-1">Konfirmasi Password Baru</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full rounded-lg border-default-200 focus:border-primary focus:ring-primary dark:bg-default-50">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-3">
                            <a href="{{ route('users.index') }}" class="px-4 py-2 text-default-700 bg-default-100 hover:bg-default-200 rounded-lg transition-colors">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-600 transition-colors">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
