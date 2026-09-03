<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use App\Exports\PenjualanExport;
use Maatwebsite\Excel\Facades\Excel;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.penjualan.index', compact('penjualans'));
    }

    public function updateStatus(Request $request, Penjualan $penjualan)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
            'alasan' => 'nullable|string|required_if:status,cancelled',
        ]);

        $oldStatus = $penjualan->status;
        $newStatus = $request->status;

        // Jika status berubah ke 'cancelled', kembalikan stok
        if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {
            foreach ($penjualan->details as $detail) {
                $variant = \App\Models\ProductVariant::find($detail->produk_variant_id);
                if ($variant) {
                    $variant->increment('quantity', $detail->quantity);
                }
            }
        }

        $penjualan->update([
            'status' => $newStatus,
            'alasan' => $newStatus === 'cancelled' ? $request->alasan : null,
        ]);

        return redirect()->back()->with('success', 'Status penjualan berhasil diperbarui.');
    }

    public function show($id)
    {
        $penjualan = Penjualan::with(['user', 'details.productVariant.product', 'details.productVariant.variantImage', 'address', 'payment'])->findOrFail($id);
        return view('admin.penjualan.show', compact('penjualan'));
    }

    public function export()
{
    return Excel::download(new PenjualanExport, 'laporan-penjualan-' . now()->format('Ymd-His') . '.xlsx');
}
}
