<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Produk;
use App\Models\Prediksi;
use App\Models\Penjualan;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $stokAman = Produk::whereRaw('stok > stok_minimum')->count();
        $stokKurang = Produk::whereRaw('stok <= stok_minimum')->count();
        $stokBerlebih = Produk::whereRaw('stok > (stok_minimum * 3)')->count(); // Example threshold

        // Format Penjualan 7 hari terakhir untuk Chart.js
        $tanggalLabels = [];
        $penjualanData = [];
        for ($i = 6; $i >= 0; $i--) {
            $dateStr = Carbon::now()->subDays($i)->toDateString();
            $tanggalLabels[] = Carbon::now()->subDays($i)->isoFormat('dddd'); // Menampilkan hari (mis. Senin)
            
            // Summerize daily sales qty
            $sumQty = Penjualan::whereDate('tanggal', $dateStr)->with('details')->get()->pluck('details')->flatten()->sum('qty');
            $penjualanData[] = $sumQty;
        }

        $prediksiBesok = Prediksi::with('produk')->whereDate('tanggal', Carbon::now()->addDay()->toDateString())->get();

        return view('dashboard', compact(
            'totalProduk', 'stokAman', 'stokKurang', 'stokBerlebih',
            'tanggalLabels', 'penjualanData', 'prediksiBesok'
        ));
    }
}
