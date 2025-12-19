<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasFactory;

    protected $table = 'pembelian';

    protected $fillable = [
        'supplier_id',
        'invoice_number',
        'purchase_date',
        'total_amount',
        'status'
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'total_amount' => 'decimal:2'
    ];

    /**
     * Relasi ke Supplier
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Relasi ke Detail Pembelian
     */
    public function details()
    {
        return $this->hasMany(DetailPembelian::class);
    }

    /**
     * Generate invoice number otomatis
     */
    public static function generateInvoiceNumber()
    {
        $year = date('Y');
        $month = date('m');
        $prefix = 'PO-' . $year . $month;

        $lastInvoice = self::where('invoice_number', 'LIKE', $prefix . '%')
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice->invoice_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $prefix . '-' . $newNumber;
    }

    /**
     * Update stok product variants saat status berubah ke 'received'
     */
    // public function updateStock()
    // {
    //     if ($this->status === 'received') {
    //         foreach ($this->details as $detail) {
    //             // Update stok di product_variants
    //             $variant = ProductVariant::find($detail->product_variant_id);
    //             if ($variant) {
    //                 $variant->increment('quantity', $detail->quantity);
    //             }
    //         }
    //     }
    // }
}
