<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Produk;
use App\Models\Prediksi;
use App\Models\PenjualanDetail;
use App\Models\Permintaan;
use App\Services\FuzzyTsukamotoService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PrediksiController extends Controller
{
    public function index()
    {
        $tanggalBesok = Carbon::tomorrow()->toDateString();

        $prediksis = Prediksi::with('produk')
            ->whereDate('tanggal', $tanggalBesok)
            ->paginate(10);

        // Hitung summary dari semua data (bukan hanya halaman saat ini)
        $summaryAman     = Prediksi::whereDate('tanggal', $tanggalBesok)->where('status', 'Aman')->count();
        $summaryKurang   = Prediksi::whereDate('tanggal', $tanggalBesok)->where('status', 'Kurang')->count();
        $summaryBerlebih = Prediksi::whereDate('tanggal', $tanggalBesok)->where('status', 'Berlebih')->count();

        return view('prediksi.index', compact('prediksis', 'summaryAman', 'summaryKurang', 'summaryBerlebih'));
    }

    public function proses(FuzzyTsukamotoService $fuzzyService)
    {
        $produks = Produk::all();
        $tanggalSekarang = Carbon::now()->toDateString();
        $tanggalPrediksi = Carbon::tomorrow()->toDateString();

        foreach ($produks as $produk) {
            // Ambil total qty terjual hari ini
            $penjualanToday = PenjualanDetail::whereHas('penjualan', function ($q) use ($tanggalSekarang) {
                $q->whereDate('tanggal', $tanggalSekarang);
            })->where('produk_id', $produk->id)->sum('qty');

            // Ambil total permintaan hari ini dari input Telegram (0 jika tidak ada input)
            $permintaanToday = Permintaan::where('produk_id', $produk->id)
                ->whereDate('tanggal', $tanggalSekarang)
                ->sum('qty');

            // Fallback penjualan: jika hari ini 0, gunakan rata-rata data historis penjualan harian
            if ($penjualanToday <= 0) {
                $avgPenjualan = $this->getAvgPenjualanPerHari($produk->id);
                $p_val = $avgPenjualan > 0 ? $avgPenjualan : $produk->stok_minimum;
            } else {
                $p_val = $penjualanToday;
            }

            // Permintaan: Jika tidak ada input pesanan dari Telegram, anggap kemurniannya 0
            $perm_val = $permintaanToday; // bisa 0

            // Dapatkan batas maksimum riwayat untuk perhitungan dinamis Tsukamoto
            $maxPenjualan = PenjualanDetail::where('produk_id', $produk->id)->max('qty') ?? 10;
            $maxPermintaan = Permintaan::where('produk_id', $produk->id)->max('qty') ?? 10;

            // Jalankan logika Fuzzy Tsukamoto
            $hasil = $fuzzyService->hitung(
                $p_val,
                $perm_val,
                $maxPenjualan,
                $maxPermintaan,
                $produk->stok_minimum * 2, // stok aman = 2x min
                $produk->stok_minimum,
                $produk->stok_minimum * 3  // stok max = 3x min
            );

            // Menentukan status persediaan berdasarkan stok aslinya dan hasil prediksi
            $statusDisplay = $this->tentukanStatus($produk->stok, $hasil['hasil'], $produk->stok_minimum);

            // Simpan atau perbarui data prediksi ke database
            Prediksi::updateOrCreate(
                ['tanggal' => $tanggalPrediksi, 'produk_id' => $produk->id],
                [
                    'hasil_prediksi'  => $hasil['hasil'],
                    'status'          => $statusDisplay,
                    'permintaan_qty'  => $permintaanToday,
                    'penjualan_qty'   => $penjualanToday,
                ]
            );
        }

        return redirect()->route('prediksi.index')->with('success', 'Prediksi berhasil diproses untuk besok.');
    }

    /**
     * Hitung rata-rata penjualan per hari dari data historis produk.
     */
    private function getAvgPenjualanPerHari(int $produkId): float
    {
        // Jumlahkan total penjualan per tanggal, kemudian hitung rata-ratanya
        $result = DB::table('penjualan_details')
            ->join('penjualans', 'penjualans.id', '=', 'penjualan_details.penjualan_id')
            ->where('penjualan_details.produk_id', $produkId)
            ->select(DB::raw('DATE(penjualans.tanggal) as tgl'), DB::raw('SUM(penjualan_details.qty) as total'))
            ->groupBy('tgl')
            ->get();

        if ($result->isEmpty()) return 0;

        $totalQty = $result->sum('total');
        $jumlahHari = $result->count();

        return round($totalQty / $jumlahHari, 2);
    }

    /**
     * Tentukan status: Aman, Kurang, atau Berlebih berdasarkan stok saat ini vs prediksi.
     */
    private function tentukanStatus(float $stokSaatIni, float $prediksi, float $stokMin): string
    {
        if ($stokSaatIni < $stokMin) {
            return 'Kurang';
        } elseif ($stokSaatIni > $prediksi * 1.5) {
            return 'Berlebih';
        } else {
            return 'Aman';
        }
    }
}
