<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brands extends Model
{
    use HasFactory;

    protected $table = 'brands';

    protected $fillable = [
        'nama_brand',
        'slug',
        'logo_brand',
    ];

    public function product()
    {
        return $this->hasMany(Produk::class, 'brand_id');
    }
}
