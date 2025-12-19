<?php

namespace App\Http\Controllers\Admin;

use App\Models\KategoriProduk;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class KategoriProdukController extends Controller
{
    public function index()
    {
        $kategoriProduk = KategoriProduk::paginate(10);
        return view('admin.kategori_produk.index', compact('kategoriProduk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategori_produk,nama_kategori',
        ]);

        KategoriProduk::create([
            'nama_kategori' => $request->nama_kategori,
            'slug' => Str::slug($request->nama_kategori),
        ]);

        return redirect()->route('kategori-produk.index')->with('success', 'Kategori produk berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategori_produk,nama_kategori,' . $id,
        ]);

        $kategoriProduk = KategoriProduk::findOrFail($id);

        $kategoriProduk->update([
            'nama_kategori' => $request->nama_kategori,
            'slug' => Str::slug($request->nama_kategori),
        ]);

        return redirect()->route('kategori-produk.index')->with('success', 'Kategori produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategoriProduk = KategoriProduk::findOrFail($id);
        $kategoriProduk->delete();

        return redirect()->route('kategori-produk.index')->with('success', 'Kategori produk berhasil dihapus.');
    }
}
