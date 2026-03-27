@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-8">
    <!-- Title & Action Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight text-on-surface font-headline mb-2">Laporan Rekapitulasi</h2>
            <p class="text-on-surface-variant text-lg">Konfirmasi keputusan, evaluasi akurasi sistem (MAPE), dan export dokumen cetak untuk keperluan pelaporan.</p>
        </div>
        <div class="flex gap-3">
            <button class="bg-surface-container-lowest border border-outline-variant/30 text-on-surface px-6 py-2.5 rounded-full font-bold flex items-center gap-2 hover:bg-surface-container-low transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[20px]" data-icon="description">description</span>
                Cetak PDF
            </button>
            <button class="bg-[#217346] text-white px-6 py-2.5 rounded-full font-bold flex items-center gap-2 hover:bg-[#1e663e] shadow-[0_8px_16px_rgba(33,115,70,0.2)] hover:scale-[1.02] active:scale-95 transition-all">
                <span class="material-symbols-outlined text-[20px]" data-icon="table_view">table_view</span>
                Export Excel
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Main Analysis Column -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Evaluasi Akurasi (MAPE) Card -->
            <section class="bg-surface-container-lowest rounded-3xl p-8 shadow-[0_12px_40px_rgba(25,28,30,0.04)] border border-outline-variant/10">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-bold font-headline text-on-surface">Tingkat Akurasi Sistem (MAPE)</h3>
                        <p class="text-xs text-on-surface-variant font-medium mt-1">Mean Absolute Percentage Error periode Jan 2026</p>
                    </div>
                </div>

                <!-- MAPE Value Presentation -->
                <div class="flex flex-col sm:flex-row items-center gap-8 mb-8 p-6 bg-surface-container-low rounded-2xl">
                    <div class="relative w-32 h-32 flex-shrink-0 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                            <!-- Background Circle -->
                            <circle class="text-slate-200 stroke-current" cx="50" cy="50" r="40" stroke-width="8" fill="transparent"></circle>
                            <!-- Progress Circle (12% MAPE = 88% Accuracy) -->
                            <circle class="text-primary stroke-current" cx="50" cy="50" r="40" stroke-width="8" fill="transparent" stroke-dasharray="251.2" stroke-dashoffset="30.14" stroke-linecap="round"></circle>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-3xl font-extrabold font-headline text-primary">12<span class="text-lg">%</span></span>
                        </div>
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-primary-fixed text-on-primary-fixed rounded-full text-xs font-bold mb-3">
                            <span class="material-symbols-outlined text-[14px]">verified</span> Prediksi Sangat Akurat (< 20%)
                        </div>
                        <p class="text-sm text-on-surface leading-relaxed">Tingkat error sistem saat ini hanya <strong>12%</strong>. Prediksi stok menggunakan Fuzzy Tsukamoto terbukti sangat mendekati data penjualan riil harian, membantu menghemat budget restock yang berlebihan.</p>
                    </div>
                </div>

                <!-- Table Evaluasi per Produk -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b-2 border-surface-container-low text-xs font-bold text-slate-500 uppercase tracking-wider">
                                <th class="py-3">Produk</th>
                                <th class="py-3 text-right">Prediksi (Z)</th>
                                <th class="py-3 text-right">Aktual Terjual</th>
                                <th class="py-3 text-right">Error (|A-P|)</th>
                                <th class="py-3 text-right">% Error (APE)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-container-low/50 font-medium">
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-4">Bayam Hijau</td>
                                <td class="py-4 text-right text-slate-500">85</td>
                                <td class="py-4 text-right text-on-surface font-bold">88</td>
                                <td class="py-4 text-right text-slate-500">3</td>
                                <td class="py-4 text-right text-primary font-bold">3.4%</td>
                            </tr>
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-4">Tomat Cherry</td>
                                <td class="py-4 text-right text-slate-500">115</td>
                                <td class="py-4 text-right text-on-surface font-bold">100</td>
                                <td class="py-4 text-right text-slate-500">15</td>
                                <td class="py-4 text-right text-error font-bold block">15.0% <span class="material-symbols-outlined text-[12px] text-error align-middle ml-1">warning</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Sidebar Summary -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Filter Generator Box -->
            <div class="bg-surface-container-lowest rounded-3xl p-6 shadow-[0_12px_40px_rgba(25,28,30,0.04)] border border-outline-variant/10 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-bl-[100px] -z-0"></div>
                <div class="relative z-10">
                    <h3 class="font-bold font-headline text-on-surface mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary">filter_alt</span>
                        Filter Parameter Cetak
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">Rentang Waktu</label>
                            <select class="w-full bg-surface-container-low font-medium border-none rounded-xl px-4 py-3 text-sm focus:ring-0 outline-none">
                                <option>Harian (Hari ini)</option>
                                <option>Mingguan (7 Hari)</option>
                                <option>Bulanan (Jan 2026)</option>
                                <option>Custom Range</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">Pilih Data</label>
                            <div class="space-y-2">
                                <label class="flex items-center gap-3 p-3 bg-surface-container-low rounded-xl cursor-pointer hover:bg-surface-container-high transition-colors">
                                    <input type="checkbox" checked class="w-4 h-4 text-primary bg-white rounded border-slate-300 focus:ring-primary focus:ring-2">
                                    <span class="text-sm font-medium">Laporan Stok Akhir</span>
                                </label>
                                <label class="flex items-center gap-3 p-3 bg-surface-container-low rounded-xl cursor-pointer hover:bg-surface-container-high transition-colors">
                                    <input type="checkbox" checked class="w-4 h-4 text-primary bg-white rounded border-slate-300 focus:ring-primary focus:ring-2">
                                    <span class="text-sm font-medium">Prediksi Hari Esok</span>
                                </label>
                                <label class="flex items-center gap-3 p-3 bg-surface-container-low rounded-xl cursor-pointer hover:bg-surface-container-high transition-colors">
                                    <input type="checkbox" class="w-4 h-4 text-primary bg-white rounded border-slate-300 focus:ring-primary focus:ring-2">
                                    <span class="text-sm font-medium">Log Aktivitas Admin</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
