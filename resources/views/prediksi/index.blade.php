@extends('layouts.app')

@section('title', 'Prediksi Stok')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-8">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-2">
            <h2 class="text-4xl font-extrabold tracking-tight text-on-surface font-headline">Prediksi Stok</h2>
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-widest bg-primary-fixed/30 text-primary">Fuzzy Tsukamoto Engine</span>
                <p class="text-on-surface-variant text-sm">Analisis otomatis permintaan dan penjualan harian untuk optimasi stok.</p>
            </div>
        </div>
        <button class="bg-gradient-to-br from-primary to-primary-container text-white px-8 py-3.5 rounded-full font-bold shadow-[0_8px_20px_rgba(0,107,44,0.2)] hover:scale-[1.02] active:scale-95 transition-all flex items-center gap-3">
            <span class="material-symbols-outlined animate-pulse" data-icon="auto_graph">auto_graph</span>
            Proses Prediksi Hari Ini
        </button>
    </div>

    <!-- Main Content Area -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Tabel Hasil Prediksi (Kiri) -->
        <div class="lg:col-span-8 bg-surface-container-lowest rounded-3xl p-8 shadow-[0_12px_40px_rgba(25,28,30,0.04)] h-fit">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h3 class="text-xl font-bold font-headline text-on-surface">Rekomendasi Keputusan Stok</h3>
                    <p class="text-xs text-on-surface-variant font-medium mt-1">Berdasarkan data 14 Januari 2026</p>
                </div>
                <button class="text-primary hover:bg-primary/10 px-4 py-2 rounded-xl text-sm font-bold transition-colors">
                    Filter Tanggal
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[600px]">
                    <thead>
                        <tr class="border-b-2 border-surface-container-low">
                            <th class="py-4 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Produk</th>
                            <th class="py-4 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-center">Hasil Defuzzifikasi (Z)</th>
                            <th class="py-4 text-xs font-bold text-on-surface-variant uppercase tracking-widest pr-4 text-right">Rekomendasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-low/50">
                        <!-- Data Row: Bertambah -->
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="py-5">
                                <div class="flex items-center gap-4">
                                    <div class="bg-surface-container-low w-12 h-12 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">🥬</div>
                                    <div>
                                        <p class="font-bold text-on-surface font-headline">Bayam Hijau</p>
                                        <p class="text-xs text-on-surface-variant/80">Stok Saat ini: 50 Ikat</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-5 text-center">
                                <span class="font-bold text-lg text-primary">85.4</span>
                                <span class="text-xs text-on-surface-variant"> ikat</span>
                            </td>
                            <td class="py-5 text-right pr-4">
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-tertiary-fixed text-on-tertiary-fixed text-xs font-bold">
                                    <span class="material-symbols-outlined text-[16px]">trending_up</span>
                                    BERTAMBAH
                                </span>
                            </td>
                        </tr>

                        <!-- Data Row: Tetap (Aman) -->
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="py-5">
                                <div class="flex items-center gap-4">
                                    <div class="bg-surface-container-low w-12 h-12 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">🍅</div>
                                    <div>
                                        <p class="font-bold text-on-surface font-headline">Tomat Cherry</p>
                                        <p class="text-xs text-on-surface-variant/80">Stok Saat ini: 120 Kg</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-5 text-center">
                                <span class="font-bold text-lg text-on-surface">115.0</span>
                                <span class="text-xs text-on-surface-variant"> kg</span>
                            </td>
                            <td class="py-5 text-right pr-4">
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-fixed text-on-primary-fixed text-xs font-bold">
                                    <span class="material-symbols-outlined text-[16px]">trending_flat</span>
                                    TETAP (AMAN)
                                </span>
                            </td>
                        </tr>

                        <!-- Data Row: Berkurang -->
                        <tr class="hover:bg-slate-50/50 transition-colors group border-l-4 border-error pl-4 -ml-[18px]">
                            <td class="py-5 pl-4">
                                <div class="flex items-center gap-4">
                                    <div class="bg-surface-container-low w-12 h-12 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">🥕</div>
                                    <div>
                                        <p class="font-bold text-error font-headline">Wortel Berastagi</p>
                                        <p class="text-xs text-error/80">Stok Saat ini: 8 Kg</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-5 text-center">
                                <span class="font-bold text-lg text-error">22.5</span>
                                <span class="text-xs text-error/80"> kg</span>
                            </td>
                            <td class="py-5 text-right pr-4">
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-error-container text-on-error-container text-xs font-bold">
                                    <span class="material-symbols-outlined text-[16px]">trending_down</span>
                                    BERKURANG (RESTOCK)
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-8 p-4 bg-primary-container/10 rounded-2xl border border-primary/20 flex gap-4 items-start">
                <span class="material-symbols-outlined text-primary mt-1">lightbulb</span>
                <div>
                    <h4 class="font-bold text-on-surface text-sm mb-1">Insight Hari Ini</h4>
                    <p class="text-sm text-on-surface-variant leading-relaxed">Secara keseluruhan, permintaan terpantau <strong>Tinggi</strong> untuk sayuran daun, namun penjualan sedikit <strong>Menurun</strong> di kategori umbi-umbian. Sistem menyarankan untuk segera melakukan restock Wortel sebelum kehabisan besok pagi.</p>
                </div>
            </div>
        </div>

        <!-- Detail Perhitungan Modal-like Concept (Kanan) -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-surface-container-lowest rounded-3xl p-6 shadow-[0_12px_40px_rgba(25,28,30,0.04)] border border-outline-variant/30 relative overflow-hidden">
                <!-- Background decoration -->
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-primary-container/10 rounded-full blur-2xl"></div>

                <div class="relative z-10">
                    <h3 class="font-bold font-headline text-on-surface mb-2">Detail Perhitungan: Bayam Hijau</h3>
                    <p class="text-[10px] text-on-surface-variant uppercase tracking-widest font-bold mb-6">Metode Fuzzy Tsukamoto</p>

                    <!-- Input Variables -->
                    <div class="space-y-4 mb-8">
                        <div class="bg-surface-container-low p-3 rounded-xl flex justify-between items-center">
                            <div>
                                <p class="text-[9px] text-slate-500 font-bold uppercase tracking-wider">Permintaan (x)</p>
                                <p class="font-bold text-on-surface text-sm">30 Ikat (Tinggi)</p>
                            </div>
                            <span class="material-symbols-outlined text-slate-400">arrow_right_alt</span>
                        </div>
                        <div class="bg-surface-container-low p-3 rounded-xl flex justify-between items-center">
                            <div>
                                <p class="text-[9px] text-slate-500 font-bold uppercase tracking-wider">Penjualan (y)</p>
                                <p class="font-bold text-on-surface text-sm">25 Ikat (Naik)</p>
                            </div>
                            <span class="material-symbols-outlined text-slate-400">arrow_right_alt</span>
                        </div>
                    </div>

                    <!-- Fuzzification Result -->
                    <h4 class="text-xs font-bold text-on-surface-variant mb-3">Nilai α-Predikat Tertinggi:</h4>
                    <div class="bg-surface-bright rounded-2xl border border-outline-variant/30 p-4 mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs font-bold font-mono text-primary bg-primary/10 px-2 py-0.5 rounded">Rule 1</span>
                            <span class="text-xs font-bold">α = 0.85</span>
                        </div>
                        <p class="text-[11px] text-on-surface-variant italic leading-relaxed">
                            IF Permintaan <strong>Tinggi</strong> AND Penjualan <strong>Naik</strong> THEN Stok <strong>Bertambah</strong>
                        </p>
                    </div>

                    <!-- Defuzzification Formula -->
                    <h4 class="text-xs font-bold text-on-surface-variant mb-3">Formula Defuzzifikasi (Z):</h4>
                    <div class="bg-slate-900 rounded-2xl p-4 text-center font-mono text-green-400 text-sm overflow-x-auto">
                        Z = \frac{\sum(\alpha_i \times z_i)}{\sum \alpha_i} = 85.4
                    </div>

                    <p class="text-[10px] text-center mt-3 text-slate-400">Hasil perhitungan pembulatan ke desimal terdekat.</p>
                </div>
            </div>
            
            <a href="#" class="w-full bg-slate-100 text-slate-600 block text-center py-3 rounded-full text-sm font-bold border border-slate-200 hover:bg-slate-200 transition-colors">
                Unduh PDF Laporan Metodologi
            </a>
        </div>

    </div>
</div>
@endsection
