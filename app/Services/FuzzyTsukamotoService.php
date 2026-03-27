<?php

namespace App\Services;

class FuzzyTsukamotoService
{
    protected $config;

    public function __construct()
    {
        $this->config = config('fuzzy');
    }

    /**
     * Fuzzifikasi keanggotaan turun
     */
    private function turun($x, $min, $max)
    {
        if ($x <= $min) return 1;
        if ($x >= $max) return 0;
        return ($max - $x) / ($max - $min);
    }

    /**
     * Fuzzifikasi keanggotaan naik
     */
    private function naik($x, $min, $max)
    {
        if ($x <= $min) return 0;
        if ($x >= $max) return 1;
        return ($x - $min) / ($max - $min);
    }

    /**
     * Fuzzifikasi keanggotaan stabil/sedang (trapesium/segitiga)
     */
    private function sedang($x, $min, $max)
    {
        $mid = ($max + $min) / 2;
        if ($x <= $min || $x >= $max) return 0;
        if ($x > $min && $x <= $mid) return ($x - $min) / ($mid - $min);
        if ($x > $mid && $x < $max) return ($max - $x) / ($max - $mid);
        return 0; // fallback
    }

    /**
     * Proses Perhitungan Fuzzy Tsukamoto
     */
    public function hitung($penjualan, $permintaan, $stokAman, $stokMin, $stokMax)
    {
        $p_rendah = $this->config['penjualan']['rendah'];
        $p_sedang = $this->config['penjualan']['sedang'];
        $p_tinggi = $this->config['penjualan']['tinggi'];

        $perm_rendah = $this->config['permintaan']['rendah'];
        $perm_sedang = $this->config['permintaan']['sedang'];
        $perm_tinggi = $this->config['permintaan']['tinggi'];

        // Fuzzifikasi Penjualan (Turun, Stabil, Naik)
        $penjualanTurun = $this->turun($penjualan, $p_rendah['min'], $p_rendah['max']);
        $penjualanStabil = $this->sedang($penjualan, $p_sedang['min'], $p_sedang['max']);
        $penjualanNaik = $this->naik($penjualan, $p_tinggi['min'], $p_tinggi['max']);

        // Fuzzifikasi Permintaan (Rendah, Sedang, Tinggi)
        $permintaanRendah = $this->turun($permintaan, $perm_rendah['min'], $perm_rendah['max']);
        $permintaanSedang = $this->sedang($permintaan, $perm_sedang['min'], $perm_sedang['max']);
        $permintaanTinggi = $this->naik($permintaan, $perm_tinggi['min'], $perm_tinggi['max']);

        // Rule Base & Inferensi
        $rules = [];
        
        // R1: IF Penjualan NAIK AND Permintaan TINGGI → BERTAMBAH
        $alpha1 = min($penjualanNaik, $permintaanTinggi);
        $z1 = $stokAman + ($alpha1 * ($stokMax - $stokAman));
        $rules[] = ['alpha' => $alpha1, 'z' => $z1];

        // R2: IF Penjualan NAIK AND Permintaan SEDANG → TETAP
        $alpha2 = min($penjualanNaik, $permintaanSedang);
        $z2 = $stokAman;
        $rules[] = ['alpha' => $alpha2, 'z' => $z2];

        // R3: IF Penjualan NAIK AND Permintaan RENDAH → TETAP
        $alpha3 = min($penjualanNaik, $permintaanRendah);
        $z3 = $stokAman;
        $rules[] = ['alpha' => $alpha3, 'z' => $z3];

        // R4: IF Penjualan STABIL AND Permintaan TINGGI → TETAP
        $alpha4 = min($penjualanStabil, $permintaanTinggi);
        $z4 = $stokAman;
        $rules[] = ['alpha' => $alpha4, 'z' => $z4];

        // R5: IF Penjualan STABIL AND Permintaan SEDANG → TETAP
        $alpha5 = min($penjualanStabil, $permintaanSedang);
        $z5 = $stokAman;
        $rules[] = ['alpha' => $alpha5, 'z' => $z5];

        // R6: IF Penjualan STABIL AND Permintaan RENDAH → BERKURANG
        $alpha6 = min($penjualanStabil, $permintaanRendah);
        $z6 = $stokMin + ((1 - $alpha6) * ($stokAman - $stokMin));
        $rules[] = ['alpha' => $alpha6, 'z' => $z6];

        // R7: IF Penjualan TURUN AND Permintaan TINGGI → TETAP
        $alpha7 = min($penjualanTurun, $permintaanTinggi);
        $z7 = $stokAman;
        $rules[] = ['alpha' => $alpha7, 'z' => $z7];

        // R8: IF Penjualan TURUN AND Permintaan SEDANG → BERKURANG
        $alpha8 = min($penjualanTurun, $permintaanSedang);
        $z8 = $stokMin + ((1 - $alpha8) * ($stokAman - $stokMin));
        $rules[] = ['alpha' => $alpha8, 'z' => $z8];

        // R9: IF Penjualan TURUN AND Permintaan RENDAH → BERKURANG
        $alpha9 = min($penjualanTurun, $permintaanRendah);
        $z9 = $stokMin + ((1 - $alpha9) * ($stokAman - $stokMin));
        $rules[] = ['alpha' => $alpha9, 'z' => $z9];

        // Defuzzifikasi
        $totalAlphaZ = 0;
        $totalAlpha = 0;

        foreach ($rules as $rule) {
            $totalAlphaZ += ($rule['alpha'] * $rule['z']);
            $totalAlpha += $rule['alpha'];
        }

        $hasil = $totalAlpha > 0 ? ($totalAlphaZ / $totalAlpha) : $stokAman;

        // Interpretasi Hasil
        $status = 'Tetap';
        if ($hasil < $stokAman) {
            $status = 'Berkurang';
        } elseif ($hasil > $stokAman) {
            $status = 'Bertambah';
        }

        return [
            'hasil' => round($hasil, 2),
            'status' => $status,
            'rules' => $rules
        ];
    }
}
