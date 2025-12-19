<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'penjualan_id',
        'payment_method',
        'amount',
        'status',
        'transaction_id',
        'payment_date',
        'proof_image', // We will add this column
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }
}
