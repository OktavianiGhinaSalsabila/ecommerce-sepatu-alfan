@extends('layouts.admin')

@section('content')
    <div class="p-6 space-y-6">

        @include('layouts.shared.admin-page-title', ['subtitle' => 'Manajemen User', 'title' => 'Daftar Admin'])

        <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-default-200 bg-gradient-to-r from-default-50 to-white dark:from-default-100 dark:to-default-50">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h4 class="text-xl font-bold text-default-950">Daftar Admin</h4>
                        <p class="text-sm text-default-600 mt-1">Kelola akun administrator</p>
                    </div>
                    <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary-600 transition-colors">
                        <i class="ti ti-plus"></i>
                        Tambah Admin
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-default-200">
                    <thead class="bg-default-50 dark:bg-default-100">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase tracking-wider">Nama</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-default-700 uppercase tracking-wider">Email</th>
                            <th scope="col" class="px-6 py-4 text-center text-xs font-semibold text-default-700 uppercase tracking-wider">Dibuat Pada</th>
                            <th scope="col" class="px-6 py-4 text-center text-xs font-semibold text-default-700 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-default-50 divide-y divide-default-200">
                        @forelse ($users as $user)
                            <tr class="hover:bg-blue-50 dark:hover:bg-default-100 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-full bg-primary-100 text-primary-600 flex items-center justify-center font-bold text-lg">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-default-900">{{ $user->name }}</p>
                                            @if($user->id === auth()->id())
                                                <span class="text-xs text-primary font-medium">(Anda)</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-default-700">{{ $user->email }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="text-sm text-default-700">{{ $user->created_at->format('d M Y') }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('users.edit', $user->id) }}" class="inline-flex items-center justify-center h-9 w-9 rounded-full bg-yellow-100 text-yellow-600 hover:bg-yellow-200 transition-colors" title="Edit">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus admin ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center h-9 w-9 rounded-full bg-red-100 text-red-600 hover:bg-red-200 transition-colors" title="Hapus">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-default-500">
                                    Belum ada data admin.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
