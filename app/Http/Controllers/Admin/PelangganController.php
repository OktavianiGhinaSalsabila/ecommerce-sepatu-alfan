<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        // Fetch users who have the role 'user' or just all users for now if roles aren't strictly set up yet.
        // Assuming 'user' role exists. If not, we might need to adjust.
        // For safety, let's just get all users and maybe filter in the view or query if we know the role name.
        // Usually Spatie permission uses a relationship.

        // Let's try to get users with role 'user'. If that fails (role doesn't exist), we might get an error.
        // Alternatively, just get all users.

        $pelanggans = User::role('user')->get();
        // dd($pelanggans);
        // If the above returns empty because roles aren't seeded, we might want to fallback or just show all.
        // But let's assume the system is set up with roles.

        return view('admin.pelanggan.index', compact('pelanggans'));
    }

    public function show($id)
    {
        $pelanggan = User::with(['alamat', 'penjualan'])->findOrFail($id);
        return view('admin.pelanggan.show', compact('pelanggan'));
    }
}
