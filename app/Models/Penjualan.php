<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan';

    protected $fillable = [
        'invoice_number',
        'user_id',
        'user_address_id',
        'order_date',
        'subtotal',
        'shipping_cost',
        'total_amount',
        'status',
        'shipping_courier',
        'shipping_receipt_number',
        'notes',
        'alasan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(AlamatUser::class, 'user_address_id');
    }

    public function details()
    {
        return $this->hasMany(DetailPenjualan::class, 'penjualan_id');
    }

    public function payment()
    {
        return $this->hasOne(Pembayaran::class, 'penjualan_id');
    }
}
