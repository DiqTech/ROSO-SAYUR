<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Models\Produk;
use App\Models\Permintaan;
use App\Services\FuzzyTsukamotoService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class TelegramWebhookController extends Controller
{
    /**
     * Handle incoming webhook updates from Telegram.
     */
    public function handle(Request $request, FuzzyTsukamotoService $fuzzyService)
    {
        // For local development, check if the webhook setup is correct.
        // It's recommended to log incoming payloads for debugging.
        Log::info('Telegram Webhook Payload:', $request->all());

        try {
            $update = Telegram::commandsHandler(true);
            
            // If the message is a command, SDK will handle it.
            // But we also want to parse standard text messages for manual input.
            $message = $update->getMessage();
            
            if ($message) {
                // Security Check (Single Owner Rule)
                $chatId = $message->getChat()->getId();
                $ownerId = env('TELEGRAM_OWNER_CHAT_ID');
                
                if ((string)$chatId !== (string)$ownerId) {
                    Telegram::sendMessage([
                        'chat_id' => $chatId,
                        'text' => 'Maaf, bot ini bersifat privat dan hanya merespons Owner terdaftar (ROSO SAYUR).'
                    ]);
                    return response('Unauthorized', 403);
                }

                $text = $message->getText();

                // Check if it's NOT a command (doesn't start with /)
                if ($text && !str_starts_with($text, '/')) {
                    $this->parsePermintaanInput($chatId, $text);
                }
            }
        } catch (\Exception $e) {
            Log::error("Telegram Webhook Error: " . $e->getMessage());
        }

        return response('OK', 200);
    }

    /**
     * Parse plaintext input like "Bayam: 20 \n Tomat: 10"
     */
    private function parsePermintaanInput($chatId, $text)
    {
        $lines = explode("\n", $text);
        $success = [];
        $failed = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Format check: "Product Name: Qty"
            if (str_contains($line, ':')) {
                [$namaProduk, $qty] = array_map('trim', explode(':', $line, 2));

                $produk = Produk::where('nama', 'like', "%{$namaProduk}%")->first();
                if ($produk) {
                    Permintaan::create([
                        'tanggal' => Carbon::now()->toDateString(),
                        'produk_id' => $produk->id,
                        'qty' => (float)$qty,
                    ]);
                    $success[] = "✅ {$produk->nama}: {$qty} {$produk->satuan}";
                } else {
                    $failed[] = "❌ {$namaProduk} (Produk tidak ditemukan)";
                }
            } else {
                $failed[] = "⚠️ Format salah: '{$line}'. Gunakan format 'Nama Produk: Qty'.";
            }
        }

        $reply = "📝 *Ringkasan Input Permintaan* (" . date('d M Y') . ")\n\n";
        
        if (count($success) > 0) {
            $reply .= "*Berhasil Dicatat:*\n" . implode("\n", $success) . "\n\n";
        }
        
        if (count($failed) > 0) {
            $reply .= "*Gagal/Perlu Diperbaiki:*\n" . implode("\n", $failed) . "\n\n";
        }

        $reply .= "Gunakan perintah /prediksi untuk melihat saran stok.";

        Telegram::sendMessage([
            'chat_id' => $chatId,
            'text' => $reply,
            'parse_mode' => 'Markdown'
        ]);
    }
}
