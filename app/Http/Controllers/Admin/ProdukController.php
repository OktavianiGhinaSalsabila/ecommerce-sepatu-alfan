<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brands;
use App\Models\FotoProduk;
use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Models\Variant;
use App\Http\Requests\StoreProdukRequest;
use App\Http\Requests\UpdateProdukRequest;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $products = Produk::with(['kategoriProduk'])->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.produk.index', compact('products'));
    }

    public function create()
    {
        $brand = Brands::pluck('nama_brand', 'id');
        // $satuan = Satuan::pluck('nama_satuan', 'id');
        $kategori = KategoriProduk::pluck('nama_kategori', 'id');

        return view('admin.produk.create', compact('kategori', 'brand'));
    }

    public function store(StoreProdukRequest $request)
    {

        Produk::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description ?? null,
            'gender' => $request->gender,
            'brand_id' => $request->brand_id,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show($id)
{
        $product = Produk::with([
        'variantImage',
        'kategoriProduk',
        'brand',
        'productVariants',
    ])->findOrFail($id);

    return view('admin.produk.show', compact('product'));
}

    public function edit($id)
    {
        $product = Produk::with('variantImage')->findOrFail($id);
        $brand = Brands::pluck('nama_brand', 'id');
        // $satuan = Satuan::pluck('nama_satuan', 'id');
        $kategori = KategoriProduk::pluck('nama_kategori', 'id');

        return view('admin.produk.edit', compact('product', 'kategori', 'brand'));
    }

    public function update(UpdateProdukRequest $request, $id)
    {
        $product = Produk::with('variantImage')->findOrFail($id);

          $foto_path = $product->foto_path;

        if ($request->hasFile('foto_produk')) {
            if ($foto_path && Storage::disk('public')->exists($foto_path)) {
                Storage::disk('public')->delete($foto_path);
            }

            $foto_path = $request->file('foto_produk')->store('product', 'public');
        }

        $product->update([
            // 'sku' => $request->sku,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description ?? null,
            'gender' => $request->gender,
            // 'selling_price' => $request->selling_price,
            // 'cost_price' => $request->cost_price,
            // 'weight_in_grams' => $request->weight_in_grams ?? 0,
            'brand_id' => $request->brand_id,
            'category_id' => $request->category_id,
            // 'foto_path' => $foto_path,

            // 'unit_id' => $request->unit_id,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $product = Produk::findOrFail($id);

        // // Delete associated photos from storage and database
        // foreach ($product->fotoProduk as $photo) {
        //     try {
        //         Storage::disk('public')->delete($photo->foto_path);
        //     } catch (\Exception $e) {
        //         // ignore deletion failure
        //     }
        //     $photo->delete();
        // }

        $product->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
