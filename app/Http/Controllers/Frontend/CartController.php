<?php

namespace App\Http\Controllers\Frontend;

use DB;
use App\Models\Cart;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function cart()
    {

        // menampilkan barang dikeranjang berdasarkan user
        $user_id = auth()->user()->id;

        $cart = Cart::with([
            'user',
            'productVariant.variantImage',
            'productVariant.activePromotionItem',
            'productVariant.product' => function ($query) {
                $query->withAvg('ulasanApproved', 'rating')
                    ->withCount('ulasanApproved');
            }
        ])
            ->where('user_id', $user_id)->get();

        $item = $cart->count();

        // dd($cart);
        return view('pages.cart', compact('user_id', 'cart', 'item'));
    }
    // stop
// menambahkan barang kekeranjang
    public function addToCart(Request $request, $id)
    {
        // Dapatkan nilai quantity dari input POST
        $quantity = $request->input('quantity', 1); // Default quantity is 1 if not specified
        $user_id = auth()->user()->id;

        // Ambil data variant
        $variant = \App\Models\ProductVariant::findOrFail($id);

        // Cek apakah barang sudah ada di keranjang
        $existingCart = Cart::where('user_id', $user_id)
            ->where('product_variant_id', $id)
            ->first();

        if ($existingCart) {
            // Update quantity
            $existingCart->update([
                'quantity' => $existingCart->quantity + $quantity,
                // Jika perlu update harga: 'harga' => ($existingCart->quantity + $quantity) * $variant->selling_price,
            ]);
        } else {
            // Insert item baru ke keranjang
            Cart::create([
                'user_id' => $user_id,
                'product_variant_id' => $id,
                'quantity' => $quantity,
                'price' => $quantity * $variant->selling_price,
            ]);
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }
    // stop
// menambah jumlah barang
    public function incrementQuantity($id)
    {
        $cart = Cart::where('user_id', Auth::id())
            ->where('product_variant_id', $id)
            ->first();

        if ($cart) {
            $variant = ProductVariant::find($id);

            // Cek apakah stok mencukupi untuk ditambah
            if ($variant && ($cart->quantity + 1) > $variant->quantity) {
                return redirect()->back()->with('error', "Stok tidak mencukupi. Stok tersedia: {$variant->quantity}");
            }

            $newQuantity = $cart->quantity + 1;
            $cart->update([
                'quantity' => $newQuantity,
                'price' => $newQuantity * $variant->selling_price
            ]);

            return redirect()->back()->with('success', 'Quantity berhasil ditambah');
        }

        return redirect()->back()->with('error', 'Item tidak ditemukan');
    }
    // stop
// mengurangi jumlah barang
    public function decrementQuantity($id)
    {
        $cart = Cart::where('user_id', Auth::id())
            ->where('product_variant_id', $id)
            ->first();

        if ($cart) {
            // Jangan kurangi jika quantity sudah 1
            if ($cart->quantity <= 1) {
                return redirect()->back()->with('error', 'Quantity minimal adalah 1');
            }

            $variant = ProductVariant::find($id);
            $newQuantity = $cart->quantity - 1;

            $cart->update([
                'quantity' => $newQuantity,
                'price' => $newQuantity * $variant->selling_price
            ]);

            return redirect()->back()->with('success', 'Quantity berhasil dikurangi');
        }

        return redirect()->back()->with('error', 'Item tidak ditemukan');
    }
    // stop
    public function deleteCart($r)
    {
        // dd(Auth::id(), $r->id);

        Cart::where('user_id', Auth::id())->where('product_variant_id', $r)->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari keranjang.');
        // }
    }
}
