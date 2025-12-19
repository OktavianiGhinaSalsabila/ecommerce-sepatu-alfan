<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brands;
use App\Models\KategoriProduk;
use App\Models\ProductVariant;
use App\Models\Produk;

class HomeController extends Controller
{
    public function home(){
        $brands = Brands::all();
        $produkVariant = ProductVariant::with('variantImage', 'product')
                        ->where('is_active', 1)
                        ->orderBy('created_at', 'desc')
                        ->take(6)
                        ->get();
        return view('frontend.home.home', compact('brands','produkVariant'));
    }
}
