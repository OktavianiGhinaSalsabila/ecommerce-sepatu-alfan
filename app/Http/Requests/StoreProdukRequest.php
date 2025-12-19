<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // pastikan true agar request bisa dipakai tanpa policy
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'gender' => 'required|string|in:Pria,Wanita,Unisex',
            // 'selling_price' => 'required|numeric',
            // 'cost_price' => 'required|numeric',
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:kategori_produk,id',
        ];
    }

    public function messages(): array
    {
        return [
            // 'sku.required' => 'SKU wajib diisi.',
            // 'sku.unique' => 'SKU sudah digunakan.',
            'name.required' => 'Nama produk wajib diisi.',
            'gender.required' => 'Gender wajib diisi.',
            'gender.in' => 'Gender tidak valid.',
            // 'slug.required' => 'Slug wajib diisi.',
            // 'slug.unique' => 'Slug sudah digunakan.',
            'brand_id.exists' => 'Brand tidak ditemukan.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
            // 'unit_id.exists' => 'Satuan tidak ditemukan.',
            // 'product_image.*.image' => 'File harus berupa gambar.',
            // 'product_image.*.mimes' => 'Format gambar harus jpg, jpeg, atau png.',
        ];
    }
}
