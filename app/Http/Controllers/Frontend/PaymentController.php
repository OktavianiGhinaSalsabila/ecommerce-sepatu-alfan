<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function store(Request $request, $id)
    {
        //saat user mengupload bukti pembayaran..
        $request->validate([
            'proof_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'bank_name' => 'required|string',
            'account_name' => 'required|string',
        ]);

        $penjualan = Penjualan::where('user_id', Auth::id())->findOrFail($id);

        if ($request->hasFile('proof_image')) {
            $path = $request->file('proof_image')->store('payments', 'public');
//mencatat
            Pembayaran::create([
                'penjualan_id' => $penjualan->id,
                'payment_method' => 'Bank Transfer (' . $request->bank_name . ' - ' . $request->account_name . ')',
                'amount' => $penjualan->total_amount, //jumlah bayar
                'status' => 'pending', // Waiting for admin approval
                'payment_date' => now(),
                'proof_image' => $path,
            ]);

            // Update order status to processing or keep it pending but maybe add a note?
            // Usually we keep it pending until admin verifies, or change to 'processing' if that means 'payment review'.
            // Let's keep it pending but maybe we can add a flag or just rely on the existence of Pembayaran record.
            // For now, let's not change the Penjualan status automatically, or maybe change to 'processing' to indicate action taken.
            // Let's stick to 'pending' for the order until admin confirms.
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil diupload. Mohon tunggu verifikasi admin.');
    }
}
