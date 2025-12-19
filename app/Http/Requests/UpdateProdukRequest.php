<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $produkId = $this->route('produk');

        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'gender'=> 'required|string|in:Pria,Wanita,Unisex',
            // 'selling_price' => 'required|numeric',
            // 'cost_price' => 'required|numeric',
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:kategori_produk,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk wajib diisi.',
            'brand_id.exists' => 'Brand tidak ditemukan.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
            'gender.required' => 'Gender wajib diisi.',
            'gender.in' => 'Gender tidak valid.',
        ];
    }
}
