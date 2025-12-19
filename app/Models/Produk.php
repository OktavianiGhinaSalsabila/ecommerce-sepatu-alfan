<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'name',
        'slug',
        'cost_price',
        'selling_price',
        'description',
        'gender',
        'brand_id',
        'category_id',
        'foto_path',
    ];
    public function brand()
    {
        return $this->belongsTo(Brands::class, 'brand_id');
    }

    public function kategoriProduk()
    {
        return $this->belongsTo(KategoriProduk::class, 'category_id');
    }
    public function productVariants()
    {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }

    public function variantImage()
    {
        return $this->hasMany(VariantImage::class, 'product_variant_id');
    }

    public function detailPembelian()
    {
        return $this->hasManyThrough(DetailPembelian::class, ProductVariant::class, 'product_id', 'product_variant_id');
    }

    public function ulasan()
    {
        return $this->hasMany(UlasanProduk::class, 'produk_id');
    }

    public function ulasanApproved()
    {
        return $this->hasMany(UlasanProduk::class, 'produk_id')->where('status', 'approved');
    }

    public function averageRating()
    {
        return $this->ulasanApproved()->avg('rating') ?? 0;
    }

    public function totalReviews()
    {
        return $this->ulasanApproved()->count();
    }
}
