<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Supplier::create([
            'name' => 'PT. Sumber Makmur',
            'phone_number' => '021-12345678',
            'address' => 'Jl. Merdeka No. 10, Jakarta',
        ]);
        Supplier::create([
            'name' => 'CV. Sentosa Abadi',
            'phone_number' => '021-87654321',
            'address' => 'Jl. Sudirman No. 20, Bandung',
        ]);
        Supplier::create([
            'name' => 'UD. Maju Jaya',
            'phone_number' => '031-11223344',
            'address' => 'Jl. Pahlawan No. 5, Surabaya',
        ]);
    }
}
