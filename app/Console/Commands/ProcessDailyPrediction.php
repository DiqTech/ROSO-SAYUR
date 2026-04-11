<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Produk;
use App\Models\Prediksi;
use App\Models\PenjualanDetail;
use App\Models\Permintaan;
use App\Services\FuzzyTsukamotoService;
use Illuminate\Support\Carbon;
use Telegram\Bot\Laravel\Facades\Telegram;
use Illuminate\Support\Facades\Log;

class ProcessDailyPrediction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bot:prediksi-harian';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menjalankan prediksi otomatis untuk besok dan mengirim laporan ke Telegram';

    /**
     * Execute the console command.
     */
    public function handle(FuzzyTsukamotoService $fuzzyService)
    {
        $this->info('Memulai kalkulasi Prediksi Fuzzy Tsukamoto...');
        
        $produks = Produk::all();
        $tanggalSekarang = Carbon::now()->toDateString();
        $tanggalPrediksi = Carbon::tomorrow()->toDateString();

        $restockList = [];
        $totalProdukDiproses = 0;

        foreach ($produks as $produk) {
            $totalProdukDiproses++;
            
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
            $prediksi = Prediksi::updateOrCreate(
                ['tanggal' => $tanggalPrediksi, 'produk_id' => $produk->id],
                [
                    'hasil_prediksi' => $hasil['hasil'],
                    'status' => $hasil['status']
                ]
            );

            if ($hasil['status'] === 'Berkurang') {
                $qtyPrediksi = round($hasil['hasil']);
                // Kita tambahkan peringatan jika stok aktual sudah di bawah hasil prediksi yang disarankan (selisih)
                $restockList[] = "⚠️ *{$produk->nama}* (Sisa stok: {$produk->stok})\n"
                               . "     Saran disiapkan: *{$qtyPrediksi} {$produk->satuan}*";
            }
        }

        $this->info('Kalkulasi selesai. Total ' . $totalProdukDiproses . ' produk diproses.');

        // Kirim ke Telegram
        $chatId = env('TELEGRAM_OWNER_CHAT_ID');
        
        if (empty($chatId)) {
            $this->error('TELEGRAM_OWNER_CHAT_ID belum diatur pada file .env.');
            return;
        }

        $this->info("Mengirimkan notifikasi ke Telegram (Chat ID: {$chatId})...");

        // Construct Message
        $tanggalFormat = Carbon::tomorrow()->translatedFormat('l, d F Y');
        $message = "🤖 *ROSO SAYUR - Laporan Prediksi Harian*\n";
        $message .= "Menyiapkan stok untuk besok: " . $tanggalFormat . "\n\n";
        
        if (count($restockList) > 0) {
            $message .= "*[PERHATIAN RESTOCK]*\nBerdasarkan kalkulasi Fuzzy Tsukamoto, produk berikut disarankan untuk ditambah stoknya:\n\n";
            $message .= implode("\n\n", $restockList);
        } else {
            $message .= "✅ *Semua Stok Aman*\nTidak ada produk yang mendesak untuk dilakukan penambahan stok besok.";
        }
        
        $message .= "\n\n🌐 Cek detail selengkapnya di Dasbor Web.";

        try {
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown'
            ]);
            $this->info('Notifikasi Telegram berhasil dikirim!');
        } catch (\Exception $e) {
            $this->error('Gagal mengirim Telegram: ' . $e->getMessage());
            Log::error('BOT_TELEGRAM_ERROR: ' . $e->getMessage());
        }
    }
}
