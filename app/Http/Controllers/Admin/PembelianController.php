<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembelian;
use App\Models\DetailPembelian;
use App\Models\Supplier;
use App\Models\Produk;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pembelians = Pembelian::with('supplier')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.pembelian.index', compact('pembelians'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = Produk::with(['brand', 'productVariants'])
            ->orderBy('name')
            ->get();

        $invoiceNumber = Pembelian::generateInvoiceNumber();

        return view('admin.pembelian.create', compact('suppliers', 'products', 'invoiceNumber'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:supplier,id',
            'invoice_number' => 'required|string|unique:pembelian,invoice_number',
            'purchase_date' => 'required|date',
            'status' => 'required|in:ordered,received,pending',
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'required|exists:produk,id',
            'variant_ids' => 'required|array|min:1',
            'variant_ids.*' => 'required|exists:product_variants,id',
            'quantities' => 'required|array|min:1',
            'quantities.*' => 'required|integer|min:1',
            'cost_prices' => 'required|array|min:1',
            'cost_prices.*' => 'required|numeric|min:0',
        ], [
            'supplier_id.required' => 'Supplier wajib dipilih',
            'invoice_number.required' => 'Nomor invoice wajib diisi',
            'invoice_number.unique' => 'Nomor invoice sudah digunakan',
            'purchase_date.required' => 'Tanggal pembelian wajib diisi',
            'status.required' => 'Status wajib dipilih',
            'product_ids.required' => 'Minimal 1 produk harus dipilih',
            'quantities.*.required' => 'Jumlah wajib diisi',
            'quantities.*.min' => 'Jumlah minimal 1',
            'cost_prices.*.required' => 'Harga modal wajib diisi',
        ]);

        DB::beginTransaction();
        try {
            // Hitung total amount
            $totalAmount = 0;
            foreach ($request->quantities as $index => $quantity) {
                $subtotal = $quantity * $request->cost_prices[$index];
                $totalAmount += $subtotal;
            }

            // Buat pembelian
            $pembelian = Pembelian::create([
                'supplier_id' => $validated['supplier_id'],
                'invoice_number' => $validated['invoice_number'],
                'purchase_date' => $validated['purchase_date'],
                'total_amount' => $totalAmount,
                'status' => $validated['status'],
            ]);

            // Buat detail pembelian
            foreach ($request->product_ids as $index => $productId) {
                $quantity = $request->quantities[$index];
                $costPrice = $request->cost_prices[$index];
                $subtotal = $quantity * $costPrice;
                $variantId = $request->variant_ids[$index];

                DetailPembelian::create([
                    'pembelian_id' => $pembelian->id,
                    'product_variant_id' => $variantId,
                    'quantity' => $quantity,
                    'cost_price' => $costPrice,
                    'subtotal' => $subtotal,
                ]);

                // Update stok jika status = received
                if ($validated['status'] === 'received') {
                    $variant = ProductVariant::find($variantId);
                    if ($variant) {
                        $variant->increment('quantity', $quantity);
                        // Update cost_price di variant
                        $variant->update(['cost_price' => $costPrice]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('pembelian.index')
                ->with('success', 'Pembelian berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $pembelian = Pembelian::with(['supplier', 'details.productVariant.product.brand', 'details.productVariant.product.kategoriProduk'])
            ->findOrFail($id);
        // dd($pembelian);
        return view('admin.pembelian.show', compact('pembelian'));
    }

    /**
     * Update status pembelian
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:ordered,received,pending',
        ]);

        $pembelian = Pembelian::with('details')->findOrFail($id);
        $oldStatus = $pembelian->status;

        DB::beginTransaction();
        try {
            $pembelian->update(['status' => $validated['status']]);

            // Update stok jika status berubah ke 'received'
            if ($oldStatus !== 'received' && $validated['status'] === 'received') {
                foreach ($pembelian->details as $detail) {
                    $variant = ProductVariant::find($detail->product_variant_id);
                    if ($variant) {
                        $variant->increment('quantity', $detail->quantity);
                        $variant->update(['cost_price' => $detail->cost_price]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('pembelian.show', $id)
                ->with('success', 'Status pembelian berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pembelian = Pembelian::findOrFail($id);

        // Cek jika status sudah received, tidak bisa dihapus
        if ($pembelian->status === 'received') {
            return redirect()->back()
                ->with('error', 'Pembelian yang sudah diterima tidak dapat dihapus!');
        }

        $pembelian->delete();

        return redirect()->route('pembelian.index')
            ->with('success', 'Pembelian berhasil dihapus!');
    }
}
