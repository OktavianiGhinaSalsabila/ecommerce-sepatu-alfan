<?php

namespace App\Http\Controllers\Frontend;


use App\Models\Brands;
use App\Models\Produk;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use App\Models\KategoriProduk;
use App\Http\Controllers\Controller;

class ProdukController extends Controller
{
    public function produk(Request $request)
    {
        $KategoriProduk = KategoriProduk::all();
        $Brands = Brands::all();

        // Ambil satu varian per kombinasi Produk + Warna (Grouping)
        $query = ProductVariant::query()
            ->with(['product.kategoriProduk', 'product.brand', 'variantImage', 'product.productVariants', 'activePromotionItem'])
            ->where('is_active', 1)
            ->whereIn('id', function ($q) {
                $q->selectRaw('MIN(id)')
                    ->from('product_variants')
                    ->groupBy('product_id', 'color_name');
            });

        // Filter Kategori
        if ($request->filled('kategori')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->kategori);
            });
        }

        // Filter Brand
        if ($request->filled('brand')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('brand_id', $request->brand);
            });
        }

        //Filter Gender
        if ($request->filled('gender')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('gender', $request->gender);
            });
        }

        $Produk = $query->paginate(15);

        return view('products.produk', compact(
            'KategoriProduk',
            'Brands',
            'Produk'
        ));
    }

    public function show($id)
    {
        $productVariant = ProductVariant::with([
            'product.kategoriProduk',
            'product.brand',
            'variantImage',
            'activePromotionItem'
        ])->findOrFail($id);

        // Ambil semua varian dari produk yang sama
        $allVariants = ProductVariant::with('activePromotionItem')->where('product_id', $productVariant->product_id)->get();

        // Ambil daftar warna unik untuk produk ini
        $colors = $allVariants->unique('color_name');

        // Ambil daftar ukuran HANYA untuk warna yang sedang dipilih saat ini
        $sizes = $allVariants->where('color_name', $productVariant->color_name)->sortBy('size_number');

        return view('products.details', compact('productVariant', 'colors', 'sizes'));
    }
}
