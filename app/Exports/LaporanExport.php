<?php

namespace App\Exports;

use App\Models\Evaluasi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Evaluasi::with('produk')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Produk',
            'Prediksi (Z)',
            'Aktual Terjual',
            'Error',
            'MAPE (%)',
            'Tanggal Evaluasi'
        ];
    }

    public function map($evaluasi): array
    {
        return [
            $evaluasi->id,
            $evaluasi->produk->nama ?? '-',
            round($evaluasi->prediksi, 2),
            round($evaluasi->actual, 2),
            round($evaluasi->error, 2),
            round($evaluasi->mape, 2) . '%',
            $evaluasi->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
