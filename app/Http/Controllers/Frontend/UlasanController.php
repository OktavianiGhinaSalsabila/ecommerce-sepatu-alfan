<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\UlasanProduk;
use App\Models\FotoUlasan;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UlasanController extends Controller
{
    /**
     * Store a new review
     */
    public function store(Request $request)
    {
        $request->validate([
            'penjualan_id' => 'required|exists:penjualan,id',
            'produk_id' => 'required|exists:produk,id',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'comment' => 'nullable|string|max:1000',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = Auth::user();

        // Cek apakah user sudah pernah membeli produk ini dan pesanan sudah completed
        $penjualan = Penjualan::where('id', $request->penjualan_id)
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->first();

        if (!$penjualan) {
            return redirect()->back()->with('error', 'Anda hanya bisa memberikan ulasan untuk pesanan yang sudah selesai.');
        }

        // Cek apakah produk ada di detail penjualan
        $detailExists = DetailPenjualan::where('penjualan_id', $request->penjualan_id)
            ->whereHas('productVariant', function ($q) use ($request) {
                $q->where('product_id', $request->produk_id);
            })
            ->exists();

        if (!$detailExists) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan dalam pesanan ini.');
        }

        // Cek apakah user sudah pernah memberikan ulasan untuk produk ini di penjualan yang sama
        $existingReview = UlasanProduk::where('user_id', $user->id)
            ->where('produk_id', $request->produk_id)
            ->where('penjualan_id', $request->penjualan_id)
            ->first();

        if ($existingReview) {
            return redirect()->back()->with('error', 'Anda sudah memberikan ulasan untuk produk ini.');
        }

        // Buat ulasan
        $ulasan = UlasanProduk::create([
            'produk_id' => $request->produk_id,
            'user_id' => $user->id,
            'penjualan_id' => $request->penjualan_id,
            'rating' => $request->rating,
            'title' => $request->title,
            'comment' => $request->comment,
            'status' => 'approved', // Auto approve, atau bisa diubah ke 'pending' jika perlu moderasi
        ]);

        // Upload foto ulasan jika ada
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('ulasan', 'public');
                FotoUlasan::create([
                    'produk_review_id' => $ulasan->id,
                    'photo_url' => $path,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Terima kasih! Ulasan Anda berhasil disimpan.');
    }

    /**
     * Get reviews for a product (AJAX)
     */
    public function getProductReviews($produkId)
    {
        $reviews = UlasanProduk::with(['user', 'fotoUlasan'])
            ->where('produk_id', $produkId)
            ->approved()
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return response()->json($reviews);
    }
}
