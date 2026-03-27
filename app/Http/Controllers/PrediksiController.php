<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Produk;
use App\Models\Prediksi;
use App\Models\PenjualanDetail;
use App\Models\Permintaan;
use App\Services\FuzzyTsukamotoService;
use Illuminate\Support\Carbon;

class PrediksiController extends Controller
{
    public function index()
    {
        $prediksis = Prediksi::with('produk')->whereDate('tanggal', Carbon::tomorrow()->toDateString())->get();
        return view('prediksi.index', compact('prediksis'));
    }

    public function proses(FuzzyTsukamotoService $fuzzyService)
    {
        $produks = Produk::all();
        $tanggalSekarang = Carbon::now()->toDateString();
        $tanggalPrediksi = Carbon::tomorrow()->toDateString();

        foreach ($produks as $produk) {
            // Get today's sales
            $penjualanToday = PenjualanDetail::whereHas('penjualan', function ($q) use ($tanggalSekarang) {
                $q->whereDate('tanggal', $tanggalSekarang);
            })->where('produk_id', $produk->id)->sum('qty');

            // Get today's requests
            $permintaanToday = Permintaan::where('produk_id', $produk->id)
                ->whereDate('tanggal', $tanggalSekarang)
                ->sum('qty');

            // Set variables (Fallback if 0, logic might vary depending on UMKM data)
            $p_val = $penjualanToday > 0 ? $penjualanToday : 10; 
            $perm_val = $permintaanToday > 0 ? $permintaanToday : 15;

            // Run fuzzy logic
            $hasil = $fuzzyService->hitung(
                $p_val, 
                $perm_val, 
                $produk->stok_minimum * 2, // assume stok aman is 2x min
                $produk->stok_minimum, 
                $produk->stok_minimum * 3  // stok max
            );

            // Save to database
            Prediksi::updateOrCreate(
                ['tanggal' => $tanggalPrediksi, 'produk_id' => $produk->id],
                [
                    'hasil_prediksi' => $hasil['hasil'],
                    'status' => $hasil['status']
                ]
            );
        }

        return redirect()->route('prediksi.index')->with('success', 'Prediksi berhasil diproses untuk besok.');
    }
}
