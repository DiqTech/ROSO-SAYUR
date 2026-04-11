<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Models\Produk;
use App\Models\Permintaan;
use App\Services\FuzzyTsukamotoService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class TelegramWebhookController extends Controller
{
    /**
     * Handle incoming webhook updates from Telegram.
     */
    public function handle(Request $request, FuzzyTsukamotoService $fuzzyService)
    {
        Log::info('Telegram Webhook Payload:', $request->all());

        try {
            $update = Telegram::commandsHandler(true);

            $message = $update->getMessage();

            if ($message) {
                // Pengecekan Keamanan (Hanya Pemilik yang Dizinkan)
                $chatId = $message->getChat()->getId();
                $ownerId = env('TELEGRAM_OWNER_CHAT_ID');

                if ((string)$chatId !== (string)$ownerId) {
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text'    => 'Maaf, bot ini bersifat privat dan hanya merespons Owner terdaftar (ROSO SAYUR).'
                    ]);
                    return response('Unauthorized', 403);
                }

                $text = $message->getText();

                if ($text) {
                    if (str_starts_with($text, '/')) {
                        $this->handleCommands($chatId, $text);
                    } else {
                        $this->parsePermintaanInput($chatId, $text, $fuzzyService);
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error("Telegram Webhook Error: " . $e->getMessage());
        }

        return response('OK', 200);
    }

    /**
     * Menangani slash commands dari Telegram.
     */
    public function handleCommands($chatId, $text)
    {
        $command = strtolower(trim(explode(' ', $text)[0]));

        switch ($command) {
            case '/start':
                $reply = "👋 *Selamat Datang di Bot ROSO SAYUR!*\n\n"
                       . "Sistem manajemen stok otomatis terintegrasi. Anda dapat menggunakan perintah berikut:\n"
                       . "👉 `/input` - Melihat format cara input pesanan pelanggan\n"
                       . "👉 `/prediksi` - Melihat hasil saran prediksi stok untuk besok";
                break;

            case '/input':
                $reply = "📝 *Cara Input Permintaan*\n\n"
                       . "Silakan ketikkan daftar permintaan dengan format `[Nama Sayur]: [Jumlah]`.\n"
                       . "Contoh:\n\n"
                       . "`Bayam Hijau Organik: 15`\n"
                       . "`Tomat Cherry Merah: 10`\n\n"
                       . "Setiap pesanan yang Anda kirim akan langsung dikalkulasikan prediksinya! 🚀";
                break;

            case '/prediksi':
                $tanggalPrediksi = Carbon::tomorrow()->toDateString();
                $prediksis = \App\Models\Prediksi::with('produk')->where('tanggal', $tanggalPrediksi)->get();

                if ($prediksis->count() == 0) {
                    $reply = "🔍 Belum ada prediksi untuk besok. Pastikan penjualan/permintaan hari ini sudah tercatat.";
                    break;
                }

                $reply = "📈 *LAPORAN PREDIKSI STOK BESOK*\nTanggal: " . Carbon::tomorrow()->translatedFormat('d F Y') . "\n\n";
                $restockList = [];
                $amanList = [];
                $berlebihList = [];

                foreach ($prediksis as $pred) {
                    $qtyPred    = number_format($pred->hasil_prediksi, 0, ',', '.');
                    $stokSkrg   = $pred->produk->stok ?? 0;
                    $selisih    = max(0, round($pred->hasil_prediksi - $stokSkrg));

                    if ($pred->status === 'Kurang') {
                        $restockList[] = "❗ *{$pred->produk->nama}*\n"
                            . "   Stok: {$stokSkrg} | Prediksi: {$qtyPred} {$pred->produk->satuan}\n"
                            . "   → Tambah *{$selisih} {$pred->produk->satuan}*";
                    } elseif ($pred->status === 'Berlebih') {
                        $berlebihList[] = "🔵 *{$pred->produk->nama}*: Stok {$stokSkrg} (berlebih, prediksi {$qtyPred} {$pred->produk->satuan})";
                    } else {
                        $amanList[] = "✅ *{$pred->produk->nama}*: {$stokSkrg} → {$qtyPred} {$pred->produk->satuan} (Aman)";
                    }
                }

                if (count($restockList) > 0) {
                    $reply .= "*⚠️ PERLU RESTOCK:*\n" . implode("\n", $restockList) . "\n\n";
                }
                if (count($berlebihList) > 0) {
                    $reply .= "*🔵 STOK BERLEBIH:*\n" . implode("\n", $berlebihList) . "\n\n";
                }
                if (count($amanList) > 0) {
                    $reply .= "*✅ AMAN:*\n" . implode("\n", $amanList) . "\n\n";
                }

                $reply .= "Pesan ditarik dari Web Dashboard Roso Sayur.";
                break;

            default:
                $reply = "⚠️ Perintah tidak dikenali. Gunakan `/start` untuk melihat daftar perintah.";
                break;
        }

        Telegram::sendMessage([
            'chat_id'    => $chatId,
            'text'       => $reply,
            'parse_mode' => 'Markdown'
        ]);
    }

    /**
     * Parsing input teks mentah seperti "Bayam: 20\nTomat: 10"
     */
    public function parsePermintaanInput($chatId, $text, $fuzzyService)
    {
        $lines   = explode("\n", $text);
        $success = [];
        $failed  = [];
        $prediksiResults = [];

        $tanggalSekarang = Carbon::now()->toDateString();
        $tanggalPrediksi = Carbon::tomorrow()->toDateString();

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            if (str_contains($line, ':')) {
                [$namaProduk, $qty] = array_map('trim', explode(':', $line, 2));

                $produk = Produk::where('nama', 'like', "%{$namaProduk}%")->first();
                if ($produk) {
                    // Simpan permintaan dari Telegram (nilai aktual, bukan fallback)
                    Permintaan::updateOrCreate(
                        ['tanggal' => $tanggalSekarang, 'produk_id' => $produk->id],
                        ['qty' => (float)$qty]
                    );
                    $success[] = "✅ {$produk->nama}: {$qty} {$produk->satuan}";

                    // Ambil jumlah penjualan produk pada hari ini
                    $penjualanToday = \App\Models\PenjualanDetail::whereHas('penjualan', function ($q) use ($tanggalSekarang) {
                        $q->whereDate('tanggal', $tanggalSekarang);
                    })->where('produk_id', $produk->id)->sum('qty');

                    // Alternatif fallback: Gunakan rata-rata harian riwayat jika hari ini 0
                    if ($penjualanToday <= 0) {
                        $avgPenjualan = $this->getAvgPenjualanPerHari($produk->id);
                        $p_val = $avgPenjualan > 0 ? $avgPenjualan : $produk->stok_minimum;
                    } else {
                        $p_val = $penjualanToday;
                    }

                    // Permintaan dari Telegram (nilai pesanan baru yang masuk)
                    $perm_val = (float)$qty;

                    // Ambil batasan nilai tertinggi untuk domain dinamis Fuzzy
                    $maxPenjualan = \App\Models\PenjualanDetail::where('produk_id', $produk->id)->max('qty') ?? 10;
                    $maxPermintaan = \App\Models\Permintaan::where('produk_id', $produk->id)->max('qty') ?? 10;

                    // Proses nilai menggunakan algoritma Tsukamoto
                    $hasil = $fuzzyService->hitung(
                        $p_val,
                        $perm_val,
                        $maxPenjualan,
                        $maxPermintaan,
                        $produk->stok_minimum * 2,
                        $produk->stok_minimum,
                        $produk->stok_minimum * 3
                    );

                    // Tentukan klasifikasi status stok berdasarkan logika
                    $statusDisplay = $this->tentukanStatus($produk->stok, $hasil['hasil'], $produk->stok_minimum);

                    // Menyimpan data prediksi ke dalam database
                    \App\Models\Prediksi::updateOrCreate(
                        ['tanggal' => $tanggalPrediksi, 'produk_id' => $produk->id],
                        [
                            'hasil_prediksi' => $hasil['hasil'],
                            'status'         => $statusDisplay,
                            'permintaan_qty' => (float)$qty,
                            'penjualan_qty'  => $penjualanToday,
                        ]
                    );

                    $qtyPred       = number_format($hasil['hasil'], 0, ',', '.');
                    $stokSkrg      = $produk->stok ?? 0;
                    $selisih       = max(0, round($hasil['hasil'] - $stokSkrg));
                    $statusLabel   = $statusDisplay;

                    $prediksiResults[] = "🔹 *{$produk->nama}*\n"
                        . "   Stok: {$stokSkrg} | Prediksi: {$qtyPred} {$produk->satuan}\n"
                        . "   Status: {$statusLabel}" . ($statusDisplay === 'Kurang' ? " → Tambah {$selisih} {$produk->satuan}" : '');

                } else {
                    $failed[] = "❌ {$namaProduk} (Produk tidak ditemukan)";
                }
            } else {
                $failed[] = "⚠️ Format salah: '{$line}'. Gunakan format 'Nama Produk: Qty'.";
            }
        }

        $reply = "📝 *Notifikasi Berhasil* (" . date('d M Y') . ")\nData pesanan/permintaan telah berhasil masuk ke sistem.\n\n";

        if (count($success) > 0) {
            $reply .= "*Pencatatan Berhasil:*\n" . implode("\n", $success) . "\n\n";
            $reply .= "*📊 HASIL PREDIKSI UNTUK BESOK:*\n" . implode("\n", $prediksiResults) . "\n\n";
        }

        if (count($failed) > 0) {
            $reply .= "*Gagal/Perlu Diperbaiki:*\n" . implode("\n", $failed) . "\n\n";
        }

        $reply .= "Terima kasih, sistem telah diperbarui secara otomatis.";

        Telegram::sendMessage([
            'chat_id'    => $chatId,
            'text'       => $reply,
            'parse_mode' => 'Markdown'
        ]);
    }

    /**
     * Hitung rata-rata penjualan per hari dari data historis produk.
     */
    private function getAvgPenjualanPerHari(int $produkId): float
    {
        $result = DB::table('penjualan_details')
            ->join('penjualans', 'penjualans.id', '=', 'penjualan_details.penjualan_id')
            ->where('penjualan_details.produk_id', $produkId)
            ->select(DB::raw('DATE(penjualans.tanggal) as tgl'), DB::raw('SUM(penjualan_details.qty) as total'))
            ->groupBy('tgl')
            ->get();

        if ($result->isEmpty()) return 0;

        $totalQty  = $result->sum('total');
        $jumlahHari = $result->count();

        return round($totalQty / $jumlahHari, 2);
    }

    /**
     * Tentukan status: Aman, Kurang, atau Berlebih.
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
