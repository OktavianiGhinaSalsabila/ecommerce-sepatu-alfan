<?php

namespace App\Http\Controllers\Admin;

use App\Models\Produk;
use App\Models\FotoProduk;
use App\Models\VariantImage;
use Illuminate\Http\Request;
use App\Models\ProductVariant;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ProductVariantController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create($productId)
    {
        $product = Produk::with(['kategoriProduk', 'brand'])->findOrFail($productId);
        $sourceVariant = null;

        if (request()->has('source_variant_id')) {
            $sourceVariant = ProductVariant::with('variantImage')->find(request('source_variant_id'));
        }

        return view('admin.produk.varian_produk.create', compact('product', 'sourceVariant'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $productId)
    {
        $rules = [
            'color_name' => 'required|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'sizes' => 'required|array|min:1',
            'sizes.*' => 'required|integer|min:1',
            'quantities' => 'required|array|min:1',
            'quantities.*' => 'required|integer|min:0',
            'skus' => 'required|array|min:1',
            'skus.*' => 'required|string|distinct|unique:product_variants,sku',
        ];

        // Jika tidak ada source_variant_id (bukan copy), maka gambar wajib
        if (!$request->has('source_variant_id')) {
            $rules['variant_image'] = 'required|array|min:1';
            $rules['variant_image.*'] = 'image|mimes:jpeg,png,jpg|max:2048';
        }

        $request->validate($rules, [
            'skus.*.unique' => 'Salah satu SKU yang digenerate sudah terpakai.',
            'skus.*.distinct' => 'Terdapat duplikasi SKU dalam input.',
            'sizes.*.required' => 'Ukuran wajib diisi.',
            'quantities.*.required' => 'Stok wajib diisi.',
            'variant_image.required' => 'Foto varian wajib diupload.',
        ]);

        $product = Produk::findOrFail($productId);
        $savedVariants = [];

        // Handle Image Upload Logic First (to get paths)
        $imagePaths = [];
        if ($request->hasFile('variant_image')) {
            $images = $request->file('variant_image');
            foreach ($images as $index => $image) {
                $folderName = 'products/variants/' . $product->id . '/' . uniqid();
                $path = $image->store($folderName, 'public');
                $imagePaths[] = [
                    'path' => $path,
                    'is_primary' => $index == 0
                ];
            }
        } elseif ($request->has('source_variant_id')) {
            // Copy logic
            $sourceVariant = ProductVariant::with('variantImage')->find($request->source_variant_id);
            if ($sourceVariant && $sourceVariant->variantImage) {
                foreach ($sourceVariant->variantImage as $sourceImage) {
                    $imagePaths[] = [
                        'path' => $sourceImage->image_path,
                        'is_primary' => $sourceImage->is_primary
                    ];
                }
            }
        }

        // Loop through sizes to create variants
        $sizes = $request->sizes;
        $quantities = $request->quantities;
        $skus = $request->skus;

        foreach ($sizes as $index => $size) {
            $variant = ProductVariant::create([
                'product_id' => $product->id,
                'sku' => $skus[$index], // Validation ensures this exists and is unique
                'color_name' => $request->color_name,
                'size_number' => $size,
                'cost_price' => $request->cost_price,
                'selling_price' => $request->selling_price,
                'quantity' => $quantities[$index],
                'is_active' => $request->has('is_active'),
            ]);

            // Attach Images
            foreach ($imagePaths as $imgData) {
                VariantImage::create([
                    'product_variant_id' => $variant->id,
                    'image_path' => $imgData['path'],
                    'is_primary' => $imgData['is_primary'],
                ]);
            }

            $savedVariants[] = $variant;
        }

        return redirect()->route('produk.show', $product->id)
            ->with('success', count($savedVariants) . ' Varian produk berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $variant = ProductVariant::with(['product.kategoriProduk', 'product.brand', 'variantImage'])->findOrFail($id);

        return view('admin.produk.varian_produk.edit', compact('variant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $variant = ProductVariant::findOrFail($id);

        $validated = $request->validate([
            'sku' => 'required|string|max:255|unique:product_variants,sku,' . $id,
            'color_name' => 'required|string|max:255',
            'size_number' => 'required|integer|min:1',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'variant_image' => 'nullable|array',
            'variant_image.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'sku.required' => 'SKU wajib diisi',
            'sku.unique' => 'SKU sudah digunakan, gunakan SKU yang berbeda',
            'color_name.required' => 'Nama warna wajib diisi',
            'size_number.required' => 'Ukuran wajib diisi',
            'cost_price.required' => 'Harga modal wajib diisi',
            'selling_price.required' => 'Harga jual wajib diisi',
            'quantity.required' => 'Jumlah stok wajib diisi',
            'variant_image.array' => 'Foto varian harus berupa array gambar',
            'variant_image.*.image' => 'File harus berupa gambar',
            'variant_image.*.mimes' => 'Format gambar harus jpeg, png, atau jpg',
            'variant_image.*.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        $variant->update([
            'sku' => $request->sku,
            'color_name' => $request->color_name,
            'size_number' => $request->size_number,
            'cost_price' => $request->cost_price,
            'selling_price' => $request->selling_price,
            'quantity' => $request->quantity,
            'is_active' => $request->has('is_active'),
        ]);

        // Jika ada gambar baru di-upload
        if ($request->hasFile('variant_image')) {
            // Hapus foto lama
            foreach ($variant->variantImage as $foto) {
                Storage::disk('public')->delete($foto->image_path);
                $foto->delete();
            }

            // Simpan foto baru
            $images = $request->file('variant_image');
            foreach ($images as $index => $image) {
                $path = $image->store('products/variants/' . $variant->id, 'public');
                VariantImage::create([
                    'product_variant_id' => $variant->id,
                    'image_path' => $path,
                    'is_primary' => $index == 0 ? true : false,
                ]);
            }
        }

        // Update data variant (kecuali foto_path)
        $variant->update([
            'sku' => $request->input('sku'),
            'color_name' => $request->input('color_name'),
            'size_number' => $request->input('size_number'),
            'cost_price' => $request->input('cost_price'),
            'selling_price' => $request->input('selling_price'),
            'quantity' => $request->input('quantity'),
        ]);

        return redirect()
            ->route('produk.show', $variant->product_id)
            ->with('success', 'Varian produk berhasil diupdate!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $variant = ProductVariant::findOrFail($id);
        $productId = $variant->product_id;

        foreach ($variant->variantImage as $foto) {
            Storage::disk('public')->delete($foto->image_path);
        }

        // Delete the variant folder if it exists
        if (Storage::disk('public')->exists('products/variants/' . $variant->id)) {
            Storage::disk('public')->deleteDirectory('products/variants/' . $variant->id);
        }

        $variant->delete();

        return redirect()->route('produk.show', $productId)
            ->with('success', 'Varian produk berhasil dihapus!');
    }
}
