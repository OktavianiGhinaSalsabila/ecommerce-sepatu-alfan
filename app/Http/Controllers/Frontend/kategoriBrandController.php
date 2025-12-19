<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brands;
use App\Models\ProductVariant;
use App\Models\Produk;
use Illuminate\Http\Request;


class kategoriBrandController extends Controller
{
    public function kategoriBrand($slug){

         $kategoriBrands = Brands::where('slug', $slug)->firstOrFail();

        // Ambil produk berdasarkan brand dengan pagination
        $produk = ProductVariant::whereHas('product', function ($query) use ($kategoriBrands) {
                        $query->where('brand_id', $kategoriBrands->id);
                    })
                    ->with(['product', 'variantImage'])
                    ->paginate(12);

        // dd($produk);
        return view('products.kategoribrand', compact('produk', 'kategoriBrands'));
    }
}
