<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permintaan;
use App\Models\Produk;
use Illuminate\Support\Carbon;
use Telegram\Bot\Laravel\Facades\Telegram;
use Illuminate\Support\Facades\Log;

class PermintaanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalSekarang = Carbon::now()->toDateString();
        $hariIni = Permintaan::with('produk')->whereDate('tanggal', $tanggalSekarang)->get();
        
        $statusInput = 'Belum input';
        $statusWarna = 'text-slate-500 bg-slate-100';
        $waktuUpdate = null;

        if ($hariIni->count() > 0) {
            $lastUpdate = $hariIni->max('updated_at');
            $waktuUpdate = Carbon::parse($lastUpdate);
            
            // Periksa apakah lebih dari jam 22:00
            $batasWaktu = Carbon::parse($tanggalSekarang . ' 22:00:00');
            
            if ($waktuUpdate->greaterThan($batasWaktu)) {
                $statusInput = 'Terlambat';
                $statusWarna = 'text-[#ba1a1a] bg-[#ffdad6]'; // error
            } else {
                $statusInput = 'Diterima';
                $statusWarna = 'text-[#006b2c] bg-[#7ffc97]/30'; // primary
            }
        }

        // Group by tanggal untuk riwayat
        $riwayatTanggal = Permintaan::selectRaw('tanggal, MAX(updated_at) as max_updated_at')
                            ->groupBy('tanggal')
                            ->orderBy('tanggal', 'desc')
                            ->paginate(10);
                            
        // Format status riwayat per tanggal     
        $riwayatFormatted = collect($riwayatTanggal->items())->map(function($item) {
            $waktu = Carbon::parse($item->max_updated_at);
            $batas = Carbon::parse($item->tanggal . ' 22:00:00');
            
            return [
                'tanggal' => $item->tanggal,
                'status' => $waktu->greaterThan($batas) ? 'Terlambat' : 'Diterima',
                'details' => Permintaan::with('produk')->whereDate('tanggal', $item->tanggal)->get()
            ];
        });

        // Set paginator data
        $riwayatTanggal->setCollection(collect($riwayatFormatted));

        return view('permintaan.index', compact('hariIni', 'statusInput', 'statusWarna', 'waktuUpdate', 'riwayatTanggal'));
    }

    public function sendReminder(Request $request)
    {
        $chatId = env('TELEGRAM_OWNER_CHAT_ID');
        if (!$chatId) {
            return back()->with('error', 'Konfigurasi Telegram Owner Chat ID belum diatur.');
        }

        $message = "⚠️ *PENGINGAT SISTEM*\n\nAnda belum input permintaan hari ini.\nSilakan input sebelum jam 22:00 WIB agar sistem dapat menyajikan prediksi stok secara akurat untuk besok.";

        try {
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text' => $message,
                'parse_mode' => 'Markdown'
            ]);
            return back()->with('success', 'Pengingat berhasil dikirim ke Telegram Owner.');
        } catch (\Exception $e) {
            Log::error('Gagal mengirim pengingat Telegram: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim pengingat. Silakan periksa log sistem.');
        }
    }

    public function store(Request $request)
    {
        // Unused by UI but kept for compatibility backup
        $request->validate([
            'tanggal' => 'required|date',
            'produk_id' => 'required|exists:produks,id',
            'qty' => 'required|numeric|min:0.1',
        ]);

        Permintaan::create($request->all());

        return redirect()->route('permintaan.index')->with('success', 'Permintaan berhasil dicatat');
    }
}
