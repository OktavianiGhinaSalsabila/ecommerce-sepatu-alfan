<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoUlasan extends Model
{
    use HasFactory;

    protected $table = 'foto_ulasan';

    protected $fillable = [
        'produk_review_id',
        'photo_url',
    ];

    // Relasi ke Ulasan Produk
    public function ulasanProduk()
    {
        return $this->belongsTo(UlasanProduk::class, 'produk_review_id');
    }
}
