<?php

namespace App\Exports;

use App\Models\Penjualan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PenjualanExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Penjualan::with(['user', 'details.productVariant.product'])
            ->orderBy('order_date', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No Invoice',
            'Customer',
            'Tanggal Order',
            'Total Order',
            'Item Dibeli',
            'Status',
        ];
    }

    public function map($item): array
    {
        // gabungkan semua item yang dibeli dalam satu invoice
        $items = $item->details->map(function ($detail) {
            return $detail->productVariant->product->name ?? '-';
        })->unique()->implode(', ');

        return [
            $item->invoice_number,
            $item->user->name ?? '-',
            \Carbon\Carbon::parse($item->order_date)->format('d M Y'),
            'Rp ' . number_format($item->total_amount, 0, ',', '.'),
            $items,
            ucfirst($item->status),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}