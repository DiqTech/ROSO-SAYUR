<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Produk;
use App\Models\Prediksi;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Permintaan;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk  = Produk::count();
        $stokAman     = Produk::whereRaw('stok > stok_minimum')->count();
        $stokKurang   = Produk::whereRaw('stok <= stok_minimum')->count();
        $stokBerlebih = Produk::whereRaw('stok > (stok_minimum * 3)')->count();

        // Format Penjualan 7 hari terakhir untuk Chart.js
        $tanggalLabels  = [];
        $penjualanData  = [];  // volume (qty)
        $nilaiData      = [];  // nilai (Rp)
        $permintaanData = [];  // permintaan harian

        for ($i = 6; $i >= 0; $i--) {
            $dateStr = Carbon::now()->subDays($i)->toDateString();
            $tanggalLabels[] = Carbon::now()->subDays($i)->isoFormat('ddd, D MMM');

            // Volume terjual
            $sumQty = PenjualanDetail::whereHas('penjualan', fn($q) => $q->whereDate('tanggal', $dateStr))
                ->sum('qty');
            $penjualanData[] = (float) $sumQty;

            // Nilai terjual (qty * harga)
            $details = PenjualanDetail::whereHas('penjualan', fn($q) => $q->whereDate('tanggal', $dateStr))->get();
            $nilaiHarian = $details->sum(fn($d) => $d->qty * $d->harga);
            $nilaiData[] = (float) $nilaiHarian;

            // Permintaan harian
            $sumPermintaan = Permintaan::whereDate('tanggal', $dateStr)->sum('qty');
            $permintaanData[] = (float) $sumPermintaan;
        }

        $prediksiBesok = Prediksi::with('produk')
            ->whereDate('tanggal', Carbon::now()->addDay()->toDateString())
            ->get();

        return view('dashboard', compact(
            'totalProduk', 'stokAman', 'stokKurang', 'stokBerlebih',
            'tanggalLabels', 'penjualanData', 'nilaiData', 'permintaanData', 'prediksiBesok'
        ));
    }
}
