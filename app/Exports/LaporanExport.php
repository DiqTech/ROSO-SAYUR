<?php

namespace App\Exports;

use App\Models\Evaluasi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Evaluasi::with('produk')->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Produk',
            'Prediksi (Z)',
            'Aktual Terjual',
            'Error Absolut (|A-P|)',
            'MAPE (%)'
        ];
    }

    public function map($evaluasi): array
    {
        $error    = abs($evaluasi->actual - $evaluasi->prediksi);
        $ape      = $evaluasi->actual > 0 ? ($error / $evaluasi->actual * 100) : 0;
        
        return [
            $evaluasi->created_at->format('Y-m-d'),
            $evaluasi->produk->nama ?? '-',
            round($evaluasi->prediksi),
            $evaluasi->actual,
            $error,
            round($ape, 2) . '%'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
