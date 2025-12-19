<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Cart;
use App\Models\User;
use App\Models\AlamatUser;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\ProductVariant;
use App\Notifications\NewOrderNotification;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class CheckoutController extends Controller
{
    public function checkout(){
        $user = Auth::user();
        $cart = Cart::with('user', 'productVariant.product')
                ->where('user_id', $user->id)->get();
        $addresses = AlamatUser::where('user_id', $user->id)->get();

        $primaryAddress = $addresses->where('is_primary', true)->first();

        $total = 0;

        foreach ($cart as $item) {
            $total += $item->productVariant->selling_price * $item->quantity;
            // total = total + harga jual * qty

        }

        return view('pages.checkout', compact('user','cart','total', 'addresses', 'primaryAddress'));
    }

    public function store(Request $request)
    {

        // dd($request);
        $request->validate([
            'address_id' => 'required|exists:alamat_user,id',
            'notes' => 'nullable|string',
        ]);

        $user = Auth::user();

        // Use a transaction to ensure data integrity
        try {
            DB::beginTransaction();

            $cartItems = Cart::with('productVariant')->where('user_id', $user->id)->get();

            if ($cartItems->isEmpty()) {
                return redirect()->route('cart')->with('error', 'Keranjang belanja kosong.');
            }

            // Validasi stok dan hitung subtotal
            $subtotal = 0;
            foreach ($cartItems as $item) {
                // Cek apakah stok mencukupi
                if ($item->productVariant->quantity < $item->quantity) {
                    DB::rollBack();
                    return redirect()->back()->with('error', "Stok {$item->productVariant->product->name} (Ukuran: {$item->productVariant->size_number}, Warna: {$item->productVariant->color_name}) tidak mencukupi. Stok tersedia: {$item->productVariant->quantity}");
                }
                $subtotal += $item->productVariant->selling_price * $item->quantity;
                // subtotal = subtotal + 4jt * 1
            }

            // Shipping cost logic (placeholder for now)
            $shippingCost = 0;
            $totalAmount = $subtotal + $shippingCost;

            // Generate Invoice Number
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(uniqid());

            $penjualan = Penjualan::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => $user->id,
                'user_address_id' => $request->address_id,
                'order_date' => now(),
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                // 'shipping_courier' => $request->shipping_courier ?? 'Standard',
                // 'shipping_receipt_number' => null,
                'notes' => $request->notes,
            ]);

            foreach ($cartItems as $item) {
                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'produk_variant_id' => $item->product_variant_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'subtotal' => $item->price * $item->quantity,
                ]);

                // Kurangi stok produk
                $variant = ProductVariant::find($item->product_variant_id);
                if ($variant) {
                    $variant->decrement('quantity', $item->quantity);
                }
            }

            // Clear Cart
            Cart::where('user_id', $user->id)->delete();

            DB::commit();

            // Notify Admins
            $admins = User::role('admin')->get();
            Notification::send($admins, new NewOrderNotification($penjualan));

            return redirect()->route('orders.show', $penjualan->id)->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }
}
