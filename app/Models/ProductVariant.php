<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;
    protected $table = 'product_variants';

     protected $fillable = [
        'product_id',
        'color_name',
        'size_number',
        'sku',
        'cost_price',
        'selling_price',
        'quantity',
        'is_active',
        // 'foto_path'
    ];

    // protected $casts = [
    //     'cost_price' => 'decimal:2',
    //     'selling_price' => 'decimal:2',
    //     'quantity' => 'integer',
    // ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Produk::class, 'product_id');
    }

    public function variantImage()
    {
        return $this->hasMany(VariantImage::class, 'product_variant_id');
    }

    public function cart()
    {
        return $this->hasMany(Cart::class, 'product_variant_id', 'product_variant_id');
    }


}
