<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $produks = [
            [
                'name' => 'Nike Air Force 1',
                'slug' => Str::slug('Nike Air Force 1'),
                'description' => 'Sepatu ikonik dengan desain klasik dan nyaman dipakai sehari-hari.',
                'gender' => 'Unisex',
                'brand_id' => 1, // Nike
                'category_id' => 1, // misalnya "Sepatu Sneaker"
            ],
            [
                'name' => 'Adidas Ultraboost 22',
                'slug' => Str::slug('Adidas Ultraboost 22'),
                'description' => 'Sepatu lari premium dengan bantalan Boost yang sangat empuk.',
                'gender' => 'Pria',
                'brand_id' => 2, // Adidas
                'category_id' => 1,
            ],
            [
                'name' => 'Puma Suede Classic',
                'slug' => Str::slug('Puma Suede Classic'),
                'description' => 'Model klasik dengan bahan suede berkualitas tinggi.',
                'gender' => 'Wanita',
                'brand_id' => 3, // Puma
                'category_id' => 1,
            ],
        ];

        foreach ($produks as $produk) {
            Produk::create([
                'name' => $produk['name'],
                'slug' => $produk['slug'],
                'description' => $produk['description'],
                'gender' => $produk['gender'],
                'brand_id' => $produk['brand_id'],
                'category_id' => $produk['category_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
