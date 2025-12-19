<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        KategoriProduk::create(['nama_kategori' => 'Sendal', 'slug' => 'sendal']);
        KategoriProduk::create(['nama_kategori' => 'Sepatu', 'slug' => 'sepatu']);
    }
}
