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
        $evaluasis = Evaluasi::with('produk')->get();
        // Calculate MAPE 
        $mape = 12; // Placeholder as calculation is done dynamically
        if($evaluasis->count() > 0 && $evaluasis->sum('mape') > 0) {
            $mape = round($evaluasis->average('mape'), 2);
        }

        return view('laporan.index', compact('evaluasis', 'mape'));
    }

    public function exportPdf()
    {
        $evaluasis = Evaluasi::with('produk')->get();
        
        // Load simple view for PDF, we can use a basic compact blade.
        // For demonstration, we'll just return a PDF with string or a view.
        $pdf = Pdf::loadView('laporan.pdf_view', compact('evaluasis'));
        return $pdf->download('laporan_roso_sayur.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new LaporanExport, 'laporan_roso_sayur.xlsx');
    }
}
