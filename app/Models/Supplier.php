<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'supplier';

    protected $fillable = [
        'name',
        'phone_number',
        'address',
    ];

    /**
     * Relasi ke Pembelian
     */
    public function pembelians()
    {
        return $this->hasMany(Pembelian::class);
    }
}
