<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = \App\Models\Promotion::withCount('items')->latest()->paginate(10);
        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['name', 'description', 'start_date', 'end_date', 'is_active']);

        if ($request->hasFile('banner_image')) {
            $data['banner_path'] = $request->file('banner_image')->store('promotions/banners', 'public');
        }

        $promotion = \App\Models\Promotion::create($data);

        return redirect()->route('admin.promotions.index')->with('success', 'Promo berhasil dibuat.');
    }

    public function edit(\App\Models\Promotion $promotion)
    {
        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(Request $request, \App\Models\Promotion $promotion)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['name', 'description', 'start_date', 'end_date']);
        $data['is_active'] = $request->has('is_active'); // handle checkbox

        if ($request->hasFile('banner_image')) {
            if ($promotion->banner_path && \Illuminate\Support\Facades\Storage::exists('public/' . $promotion->banner_path)) {
                \Illuminate\Support\Facades\Storage::delete('public/' . $promotion->banner_path);
            }
            $data['banner_path'] = $request->file('banner_image')->store('promotions/banners', 'public');
        }

        $promotion->update($data);

        return redirect()->route('admin.promotions.index')->with('success', 'Promo berhasil diupdate.');
    }

    public function destroy(\App\Models\Promotion $promotion)
    {
        if ($promotion->banner_path && \Illuminate\Support\Facades\Storage::exists('public/' . $promotion->banner_path)) {
            \Illuminate\Support\Facades\Storage::delete('public/' . $promotion->banner_path);
        }
        $promotion->delete();
        return redirect()->route('admin.promotions.index')->with('success', 'Promo berhasil dihapus.');
    }

    public function manageItems(\App\Models\Promotion $promotion)
    {
        $promotion->load(['items.productVariant.product']);

        $variants = \App\Models\ProductVariant::with('product')->get();

        return view('admin.promotions.manage_items', compact('promotion', 'variants'));
    }

    public function storeItem(Request $request, \App\Models\Promotion $promotion)
    {
        $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'discount_price' => 'required|numeric|min:0',
        ]);

        // Check if exists
        $exists = $promotion->items()->where('product_variant_id', $request->product_variant_id)->exists();
        if ($exists) {
            return back()->with('error', 'Produk ini sudah ada dalam promo.');
        }

        $promotion->items()->create([
            'product_variant_id' => $request->product_variant_id,
            'discount_price' => $request->discount_price,
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan ke promo.');
    }

    public function destroyItem(\App\Models\Promotion $promotion, \App\Models\PromotionItem $item)
    {
        $item->delete();
        return back()->with('success', 'Produk dihapus dari promo.');
    }
}
