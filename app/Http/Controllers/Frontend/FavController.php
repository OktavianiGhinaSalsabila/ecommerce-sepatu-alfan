<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavController extends Controller
{
    public function wishlist(){
        $wishlists = Wishlist::where('user_id', Auth::id())
            ->with(['productVariant.product', 'productVariant.variantImage'])
            ->get();

        return view('pages.wishlist', compact('wishlists'));
    }

    public function addToWishlist(Request $request)
    {
        $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
        ]);

        $existingWishlist = Wishlist::where('user_id', Auth::id())
            ->where('product_variant_id', $request->product_variant_id)
            ->first();

        if ($existingWishlist) {
            return redirect()->back()->with('info', 'Produk sudah ada di wishlist Anda.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_variant_id' => $request->product_variant_id,
        ]);

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke wishlist.');
    }

    public function removeFromWishlist($productVariantId)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('product_variant_id', $productVariantId)
            ->first();

        if (!$wishlist) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan di wishlist.');
        }

        $wishlist->delete();

        return redirect()->back()->with('success', 'Produk berhasil dihapus dari wishlist.');
    }
}
