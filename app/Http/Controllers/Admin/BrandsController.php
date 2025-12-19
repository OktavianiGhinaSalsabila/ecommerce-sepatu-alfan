<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brands;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class BrandsController extends Controller
{
    public function index()
    {
        $brands = Brands::paginate(10);
        return view('admin.brands.index', compact('brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_brand' => 'required|unique:brands,nama_brand',
        ]);

        $logoPath = $request->file('logo_brand')->store('brands', 'public');

        Brands::create([
            'nama_brand' => $request->nama_brand,
            'slug' => Str::slug($request->nama_brand),
            'logo_brand' => $logoPath,
        ]);

        return redirect()->route('brands.index')->with('success', 'Brand berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $brand = Brands::findOrFail($id);

        $request->validate([
            'nama_brand' => 'required|unique:brands,nama_brand,' . $brand->id,
            'logo_brand' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $logoPath = $brand->logo_brand;

        if ($request->hasFile('logo_brand')) {
            if ($logoPath && Storage::disk('public')->exists($logoPath)) {
                Storage::disk('public')->delete($logoPath);
            }

            $logoPath = $request->file('logo_brand')->store('brands', 'public');
        }

        $brand->update([
            'nama_brand' => $request->nama_brand,
            'slug' => Str::slug($request->nama_brand),
            'logo_brand' => $logoPath,
        ]);

        return redirect()->route('brands.index')->with('success', 'Brand berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $brand = Brands::findOrFail($id);

        if ($brand->logo_brand && Storage::disk('public')->exists($brand->logo_brand)) {
            Storage::disk('public')->delete($brand->logo_brand);
        }

        $brand->delete();

        return redirect()->route('brands.index')->with('success', 'Brand berhasil dihapus.');
    }
}
