<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UlasanProduk extends Model
{
    use HasFactory;

    protected $table = 'ulasan_produk';

    protected $fillable = [
        'produk_id',
        'user_id',
        'penjualan_id',
        'rating',
        'title',
        'comment',
        'status',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    // Relasi ke Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Penjualan
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'penjualan_id');
    }

    // Relasi ke Foto Ulasan
    public function fotoUlasan()
    {
        return $this->hasMany(FotoUlasan::class, 'produk_review_id');
    }

    // Scope untuk ulasan yang sudah diapprove
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // Scope untuk ulasan pending
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
