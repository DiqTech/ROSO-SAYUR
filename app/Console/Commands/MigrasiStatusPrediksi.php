<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Prediksi;

class MigrasiStatusPrediksi extends Command
{
    protected $signature   = 'prediksi:migrasi-status';
    protected $description = 'Migrasi status lama (Berkurang/Tetap/Bertambah) ke format baru (Kurang/Aman/Berlebih)';

    public function handle()
    {
        $prediksis = Prediksi::with('produk')->get();
        $updated   = 0;

        foreach ($prediksis as $pred) {
            $stok       = $pred->produk->stok ?? 0;
            $stokMin    = $pred->produk->stok_minimum ?? 0;
            $prediksiVal = $pred->hasil_prediksi;

            if ($stok < $stokMin) {
                $newStatus = 'Kurang';
            } elseif ($stok > $prediksiVal * 1.5) {
                $newStatus = 'Berlebih';
            } else {
                $newStatus = 'Aman';
            }

            if ($pred->status !== $newStatus) {
                $pred->status = $newStatus;
                $pred->save();
                $updated++;
                $this->line("  Updated: [{$pred->produk->nama}] {$pred->status} → {$newStatus}");
            }
        }

        $this->info("Selesai! {$updated} dari {$prediksis->count()} record diperbarui.");
    }
}
