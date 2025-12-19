<?php

namespace App\Http\Controllers\Frontend;


use App\Models\Produk;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use App\Models\KategoriProduk;
use App\Http\Controllers\Controller;

class sepatuKategoriController extends Controller
{
    public function kategoriSepatu($id){

        $produk = ProductVariant::whereHas('product', function($q) use ($id) {
            $q->where('category_id', $id);
        })->with('product', 'variantImage')->paginate(12);

        $kategori = KategoriProduk::find($id);

        return view('products.kategoriSepatu', compact('produk', 'kategori'));
    }
}
