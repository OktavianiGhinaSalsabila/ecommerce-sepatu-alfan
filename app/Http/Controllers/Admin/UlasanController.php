<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UlasanProduk;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    /**
     * Display a listing of reviews
     */
    public function index(Request $request)
    {
        $query = UlasanProduk::with(['user', 'produk', 'fotoUlasan']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by rating
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $ulasans = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.ulasan.index', compact('ulasans'));
    }

    /**
     * Show review detail
     */
    public function show($id)
    {
        $ulasan = UlasanProduk::with(['user', 'produk', 'penjualan', 'fotoUlasan'])->findOrFail($id);
        return view('admin.ulasan.show', compact('ulasan'));
    }

    /**
     * Update review status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $ulasan = UlasanProduk::findOrFail($id);
        $ulasan->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status ulasan berhasil diperbarui.');
    }

    /**
     * Delete a review
     */
    public function destroy($id)
    {
        $ulasan = UlasanProduk::with('fotoUlasan')->findOrFail($id);

        // Hapus foto ulasan dari storage
        foreach ($ulasan->fotoUlasan as $foto) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($foto->photo_url);
        }

        $ulasan->delete();

        return redirect()->route('admin.ulasan.index')->with('success', 'Ulasan berhasil dihapus.');
    }
}
