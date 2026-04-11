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
        return 0; // fallback murni 0 jika di luar batas
    }

    /**
     * Proses Perhitungan Fuzzy Tsukamoto
     */
    public function hitung($penjualan, $permintaan, $maxPenjualan, $maxPermintaan, $stokAman, $stokMin, $stokMax)
    {
        // Tetapkan batasan minimal terendah demi menghindari perhitungan yang berujung pada nilai 0 mutlak
        $maxP = max($maxPenjualan, 10);
        $maxD = max($maxPermintaan, 10);

        // Dinamis Domain (Rendah, Sedang, Tinggi)
        $p_rendah = ['min' => 0, 'max' => $maxP * 0.5];
        $p_sedang = ['min' => $maxP * 0.25, 'max' => $maxP * 0.75];
        $p_tinggi = ['min' => $maxP * 0.5, 'max' => $maxP];

        $perm_rendah = ['min' => 0, 'max' => $maxD * 0.5];
        $perm_sedang = ['min' => $maxD * 0.25, 'max' => $maxD * 0.75];
        $perm_tinggi = ['min' => $maxD * 0.5, 'max' => $maxD];

        // Fuzzifikasi Penjualan (Turun, Stabil, Naik)
        $penjualanTurun = $this->turun($penjualan, $p_rendah['min'], $p_rendah['max']);
        $penjualanStabil = $this->sedang($penjualan, $p_sedang['min'], $p_sedang['max']);
        $penjualanNaik = $this->naik($penjualan, $p_tinggi['min'], $p_tinggi['max']);

        // Fuzzifikasi Permintaan (Rendah, Sedang, Tinggi)
        $permintaanRendah = $this->turun($permintaan, $perm_rendah['min'], $perm_rendah['max']);
        $permintaanSedang = $this->sedang($permintaan, $perm_sedang['min'], $perm_sedang['max']);
        $permintaanTinggi = $this->naik($permintaan, $perm_tinggi['min'], $perm_tinggi['max']);

        // Basis Aturan Kesimpulan Inferensi Tsukamoto (Rule Base)
        $rules = [];
        
        // Aturan 1 (R1): JIKA Penjualan NAIK DAN Permintaan TINGGI → Status BERTAMBAH
        $alpha1 = min($penjualanNaik, $permintaanTinggi);
        $z1 = $stokAman + ($alpha1 * ($stokMax - $stokAman));
        $rules[] = ['alpha' => $alpha1, 'z' => $z1];

        // Aturan 2 (R2): JIKA Penjualan NAIK DAN Permintaan SEDANG → Status TETAP
        $alpha2 = min($penjualanNaik, $permintaanSedang);
        $z2 = $stokAman;
        $rules[] = ['alpha' => $alpha2, 'z' => $z2];

        // Aturan 3 (R3): JIKA Penjualan NAIK DAN Permintaan RENDAH → Status TETAP
        $alpha3 = min($penjualanNaik, $permintaanRendah);
        $z3 = $stokAman;
        $rules[] = ['alpha' => $alpha3, 'z' => $z3];

        // Aturan 4 (R4): JIKA Penjualan STABIL DAN Permintaan TINGGI → Status TETAP
        $alpha4 = min($penjualanStabil, $permintaanTinggi);
        $z4 = $stokAman;
        $rules[] = ['alpha' => $alpha4, 'z' => $z4];

        // Aturan 5 (R5): JIKA Penjualan STABIL DAN Permintaan SEDANG → Status TETAP
        $alpha5 = min($penjualanStabil, $permintaanSedang);
        $z5 = $stokAman;
        $rules[] = ['alpha' => $alpha5, 'z' => $z5];

        // Aturan 6 (R6): JIKA Penjualan STABIL DAN Permintaan RENDAH → Status BERKURANG
        $alpha6 = min($penjualanStabil, $permintaanRendah);
        $z6 = $stokMin + ((1 - $alpha6) * ($stokAman - $stokMin));
        $rules[] = ['alpha' => $alpha6, 'z' => $z6];

        // Aturan 7 (R7): JIKA Penjualan TURUN DAN Permintaan TINGGI → Status TETAP
        $alpha7 = min($penjualanTurun, $permintaanTinggi);
        $z7 = $stokAman;
        $rules[] = ['alpha' => $alpha7, 'z' => $z7];

        // Aturan 8 (R8): JIKA Penjualan TURUN DAN Permintaan SEDANG → Status BERKURANG
        $alpha8 = min($penjualanTurun, $permintaanSedang);
        $z8 = $stokMin + ((1 - $alpha8) * ($stokAman - $stokMin));
        $rules[] = ['alpha' => $alpha8, 'z' => $z8];

        // Aturan 9 (R9): JIKA Penjualan TURUN DAN Permintaan RENDAH → Status BERKURANG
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
