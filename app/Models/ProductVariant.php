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

    // Relationship to Promotion Items
    public function promotionItems()
    {
        return $this->hasMany(PromotionItem::class);
    }

    // Get Active Promotion Item
    public function activePromotionItem()
    {
        return $this->hasOne(PromotionItem::class)->latest()
            ->whereHas('promotion', function ($query) {
                $query->where('is_active', true)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now());
            });
    }

    // Accessor for Display Price
    public function getPriceAfterDiscountAttribute()
    {
        $promo = $this->relations['activePromotionItem'] ?? $this->activePromotionItem;

        if ($promo) {
            return $promo->discount_price;
        }

        return $this->selling_price;
    }

    public function getHasPromoAttribute()
    {
        return $this->price_after_discount < $this->selling_price;
    }
}
