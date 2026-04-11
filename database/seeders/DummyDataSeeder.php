<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Permintaan;
use App\Models\Prediksi;
use App\Models\Evaluasi;
use Carbon\Carbon;
use Faker\Factory as Faker;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');

        Schema::disableForeignKeyConstraints();
        Produk::truncate();
        Penjualan::truncate();
        PenjualanDetail::truncate();
        Permintaan::truncate();
        Prediksi::truncate();
        Evaluasi::truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Buat 30 Data Produk Sayur, Buah, Sembako
        $katalog = [
            // Sayuran
            ['nama' => 'Bayam Hijau', 'kategori' => 'Sayuran', 'satuan' => 'ikat', 'harga' => 3000],
            ['nama' => 'Kangkung', 'kategori' => 'Sayuran', 'satuan' => 'ikat', 'harga' => 2500],
            ['nama' => 'Sawi Putih', 'kategori' => 'Sayuran', 'satuan' => 'ikat', 'harga' => 4000],
            ['nama' => 'Buncis', 'kategori' => 'Sayuran', 'satuan' => 'kg', 'harga' => 15000],
            ['nama' => 'Kacang Panjang', 'kategori' => 'Sayuran', 'satuan' => 'ikat', 'harga' => 3000],
            ['nama' => 'Wortel Brastagi', 'kategori' => 'Sayuran', 'satuan' => 'kg', 'harga' => 12000],
            ['nama' => 'Kentang Kuning', 'kategori' => 'Sayuran', 'satuan' => 'kg', 'harga' => 18000],
            ['nama' => 'Tomat Merah', 'kategori' => 'Sayuran', 'satuan' => 'kg', 'harga' => 10000],
            ['nama' => 'Kubis/Kol', 'kategori' => 'Sayuran', 'satuan' => 'kg', 'harga' => 8000],
            ['nama' => 'Cabai Rawit Merah', 'kategori' => 'Sayuran', 'satuan' => 'kg', 'harga' => 45000],
            ['nama' => 'Cabai Merah Keriting', 'kategori' => 'Sayuran', 'satuan' => 'kg', 'harga' => 40000],
            ['nama' => 'Bawang Merah', 'kategori' => 'Sayuran', 'satuan' => 'kg', 'harga' => 35000],
            ['nama' => 'Bawang Putih', 'kategori' => 'Sayuran', 'satuan' => 'kg', 'harga' => 38000],
            ['nama' => 'Terong Ungu', 'kategori' => 'Sayuran', 'satuan' => 'kg', 'harga' => 8000],
            ['nama' => 'Daun Bawang', 'kategori' => 'Sayuran', 'satuan' => 'ikat', 'harga' => 2000],
            
            // Buah
            ['nama' => 'Jeruk Peras', 'kategori' => 'Buah', 'satuan' => 'kg', 'harga' => 15000],
            ['nama' => 'Pisang Ambon', 'kategori' => 'Buah', 'satuan' => 'sisir', 'harga' => 20000],
            ['nama' => 'Pepaya California', 'kategori' => 'Buah', 'satuan' => 'buah', 'harga' => 12000],
            ['nama' => 'Semangka Merah', 'kategori' => 'Buah', 'satuan' => 'kg', 'harga' => 8000],
            ['nama' => 'Alpukat Mentega', 'kategori' => 'Buah', 'satuan' => 'kg', 'harga' => 25000],

            // Sembako
            ['nama' => 'Beras Pandan Wangi', 'kategori' => 'Sembako', 'satuan' => 'kg', 'harga' => 16000],
            ['nama' => 'Gula Pasir', 'kategori' => 'Sembako', 'satuan' => 'kg', 'harga' => 17000],
            ['nama' => 'Minyak Goreng Curah', 'kategori' => 'Sembako', 'satuan' => 'liter', 'harga' => 15000],
            ['nama' => 'Telur Ayam Horn', 'kategori' => 'Sembako', 'satuan' => 'kg', 'harga' => 28000],
            ['nama' => 'Tepung Terigu', 'kategori' => 'Sembako', 'satuan' => 'kg', 'harga' => 11000],
            ['nama' => 'Garam Halus', 'kategori' => 'Sembako', 'satuan' => 'pack', 'harga' => 3000],
            ['nama' => 'Kecap Manis', 'kategori' => 'Sembako', 'satuan' => 'botol', 'harga' => 22000],
            ['nama' => 'Mie Instan Goreng', 'kategori' => 'Sembako', 'satuan' => 'pcs', 'harga' => 3000],
            ['nama' => 'Santan Kara', 'kategori' => 'Sembako', 'satuan' => 'pcs', 'harga' => 4000],
            ['nama' => 'Kopi Bubuk', 'kategori' => 'Sembako', 'satuan' => 'pack', 'harga' => 12000],
        ];

        $produkIds = [];
        $hargaProduk = [];
        
        foreach ($katalog as $item) {
            $prod = Produk::create([
                'nama' => $item['nama'],
                'kategori' => $item['kategori'],
                'satuan' => $item['satuan'],
                'stok' => rand(5, 50),
                'stok_minimum' => rand(3, 10)
            ]);
            $produkIds[] = $prod->id;
            $hargaProduk[$prod->id] = $item['harga'];
        }

        $fuzzyService = app(\App\Services\FuzzyTsukamotoService::class);

        // 2. Generate Historical Data (Mundur 30 hari)
        $today = Carbon::today();
        $startDate = $today->copy()->subDays(30);

        // Simpan prediksi harian untuk di-evaluasi keesokan harinya
        $historyPrediksi = []; // [tanggal_bisa_dievaluasi][produk_id] = hasil_prediksi

        for ($date = $startDate; $date->lte($today); $date->addDay()) {
            $isToday = $date->isSameDay($today);
            $currentDateStr = $date->toDateString();
            
            // Generate Penjualan
            if (!$isToday) {
                $penjualan = Penjualan::create([
                    'tanggal' => $currentDateStr,
                    'total' => 0
                ]);
                $totalHarian = 0;

                foreach ($produkIds as $pid) {
                    if (rand(1, 100) > 20) { // 80% chance laku
                        // Jika ada prediksi masa lalu untuk hari ini, buat penjualan aktual yang senada (biar historis grafik masuk akal & akurat)
                        if (isset($historyPrediksi[$currentDateStr][$pid])) {
                            $pastP = $historyPrediksi[$currentDateStr][$pid];
                            // Buat aktual mendekati prediksi (error kecil kisaran 1-4)
                            $qtyJual = max(3, round($pastP + rand(-4, 4))); 
                        } else {
                            $qtyJual = rand(20, 40);
                        }
                        
                        $harga = $hargaProduk[$pid];
                        
                        PenjualanDetail::create([
                            'penjualan_id' => $penjualan->id,
                            'produk_id' => $pid,
                            'qty' => $qtyJual,
                            'harga' => $harga
                        ]);
                        $totalHarian += ($qtyJual * $harga);
                    }
                }
                $penjualan->update(['total' => $totalHarian]);
            }

            // Generate Permintaan & Prediksi & Evaluasi
            foreach ($produkIds as $pid) {
                // Determine today's sales and request
                $qtyJual = 0;
                if (!$isToday) {
                    $qtyJual = PenjualanDetail::whereHas('penjualan', function($q) use ($currentDateStr) {
                        $q->whereDate('tanggal', $currentDateStr);
                    })->where('produk_id', $pid)->sum('qty');
                }

                $qtyMinta = 0;
                if (rand(1, 100) > 30) {
                    $qtyMinta = rand(10, 50);
                    Permintaan::create([
                        'tanggal' => $currentDateStr,
                        'produk_id' => $pid,
                        'qty' => $qtyMinta
                    ]);
                }

                // 1. Evaluasi prediksi masa lalu yang jatuhnya hari ini
                if (!$isToday && isset($historyPrediksi[$currentDateStr][$pid])) {
                    $pastPrediksi = $historyPrediksi[$currentDateStr][$pid];
                    $error = abs($qtyJual - $pastPrediksi);
                    $mape = $qtyJual > 0 ? ($error / $qtyJual * 100) : 0;

                    Evaluasi::create([
                        'produk_id' => $pid,
                        'actual' => $qtyJual,
                        'prediksi' => $pastPrediksi,
                        'error' => $error,
                        'mape' => $mape,
                        'created_at' => $date->toDateTimeString(),
                        'updated_at' => $date->toDateTimeString()
                    ]);
                }

                // 2. Buat Prediksi hari ini untuk BESOK
                $prod = Produk::find($pid);
                $prediksiUntukBesokStr = $date->copy()->addDay()->toDateString();
                
                $p_val = $qtyJual > 0 ? $qtyJual : $prod->stok_minimum;
                $perm_val = $qtyMinta;

                // Max value diset 40 (sales min-max kita tadi) dan 50 (permintaan)
                $hasil = $fuzzyService->hitung(
                    $p_val,
                    $perm_val,
                    40, 
                    50, 
                    $prod->stok_minimum * 2,
                    $prod->stok_minimum,
                    $prod->stok_minimum * 3
                );
                
                $qtyPrediksi = $hasil['hasil'];
                $statusDisplay = $hasil['status']; 
                // Adjust status display based on arbitrary target
                if ($prod->stok < $prod->stok_minimum) {
                    $statusDisplay = 'Kurang';
                } elseif ($prod->stok > $qtyPrediksi * 1.5) {
                    $statusDisplay = 'Berlebih';
                } else {
                    $statusDisplay = 'Aman';
                }

                Prediksi::create([
                    'tanggal' => $prediksiUntukBesokStr,
                    'produk_id' => $pid,
                    'hasil_prediksi' => $qtyPrediksi,
                    'status' => $statusDisplay,
                    'permintaan_qty' => $perm_val,
                    'penjualan_qty' => $p_val
                ]);

                // Simpan ke array memori agar besok bisa dievaluasi
                $historyPrediksi[$prediksiUntukBesokStr][$pid] = $qtyPrediksi;
            }
        }
    }
}
