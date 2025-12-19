<?php

namespace Database\Seeders;
use App\Models\Brands;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Brands::create(['nama_brand' => 'Brand A', 'slug' => 'brand-a', 'logo_brand' => null]);
        Brands::create(['nama_brand' => 'Brand B', 'slug' => 'brand-b', 'logo_brand' => null]);
        Brands::create(['nama_brand' => 'Brand C', 'slug' => 'brand-c', 'logo_brand' => null]);
    }
}
