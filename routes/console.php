<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Schedule;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Models\Produk;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::call(function () {
    $chatId = env('TELEGRAM_OWNER_CHAT_ID');
    if (!$chatId) return;

    Telegram::sendMessage([
        'chat_id' => $chatId,
        'text' => '🌅 *Selamat pagi!* Silakan input permintaan pasar untuk hari ini dengan mengirim pesan: `Nama Sayur: Qty`. Atau gunakan perintah /input.',
        'parse_mode' => 'Markdown'
    ]);
})->dailyAt('07:00');

Schedule::call(function () {
    $chatId = env('TELEGRAM_OWNER_CHAT_ID');
    if (!$chatId) return;

    $stokKurang = Produk::whereRaw('stok <= stok_minimum')->get();
    if ($stokKurang->count() > 0) {
        $text = "🔔 *Peringatan Stok Tipis!*\n\n";
        foreach ($stokKurang as $p) {
            $text .= "- {$p->nama} (Sisa: {$p->stok} {$p->satuan})\n";
        }
        $text .= "\nMohon segera agendakan restock / panen baru.";

        Telegram::sendMessage([
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'Markdown'
        ]);
    }
})->dailyAt('17:00');

Schedule::command('bot:prediksi-harian')->dailyAt('22:00');
