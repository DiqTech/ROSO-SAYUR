<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Evaluasi;
use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;

class LaporanController extends Controller
{
    public function index()
    {
        $semuaEvaluasi = Evaluasi::all();

        // Hitung MAPE aktual dari seluruan data evaluasi (bukan hanya halaman saat ini)
        if ($semuaEvaluasi->count() > 0) {
            $totalMape = $semuaEvaluasi->sum(function ($ev) {
                // Gunakan kolom mape jika ada, atau hitung manual dari aktual/prediksi
                if ($ev->mape > 0) {
                    return $ev->mape;
                }
                if ($ev->actual > 0) {
                    return abs($ev->actual - $ev->prediksi) / $ev->actual * 100;
                }
                return 0;
            });
            $mape = round($totalMape / $semuaEvaluasi->count(), 2);
        } else {
            $mape = 0;
        }

        // Ambil data dengan pagination untuk tabel (10 per halaman)
        $evaluasis = Evaluasi::with('produk')->orderBy('created_at', 'desc')->paginate(10);
        $totalData = $semuaEvaluasi->count();

        return view('laporan.index', compact('evaluasis', 'mape', 'totalData'));
    }

    public function exportPdf()
    {
        $evaluasis = Evaluasi::with('produk')->get();
        
        // Muat tampilan sederhana untuk PDF, kita menggunakan blade compact dasar.
        // Sebagai demonstrasi, kita kembalikan PDF dengan string atau view.
        $pdf = Pdf::loadView('laporan.pdf_view', compact('evaluasis'));
        return $pdf->download('laporan_roso_sayur.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new LaporanExport, 'laporan_roso_sayur.xlsx');
    }
}
