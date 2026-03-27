@extends('layouts.app')

@section('title', 'Riwayat Penjualan')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-8">
    <!-- Header Editorial Section -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight text-on-surface font-headline mb-2">Riwayat Penjualan</h2>
            <p class="text-on-surface-variant text-lg max-w-2xl">Pantau performa harian Greenhouse Anda dengan data penjualan yang presisi dan transparan.</p>
        </div>
        <button class="bg-gradient-to-br from-primary to-primary-container text-white px-8 py-3 rounded-full font-semibold flex items-center gap-2 hover:scale-[1.02] transition-transform active:scale-95 shadow-lg shadow-primary/10">
            <span class="material-symbols-outlined" data-icon="download">download</span>
            Export Excel
        </button>
    </div>

    <!-- Bento Grid Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Input Penjualan Card -->
        <section class="lg:col-span-1">
            <div class="bg-surface-container-lowest rounded-xl p-8 shadow-[0_12px_40px_rgba(25,28,30,0.06)] h-full">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
                        <span class="material-symbols-outlined" data-icon="add_task">add_task</span>
                    </div>
                    <h3 class="text-xl font-bold font-headline">Input Penjualan Hari Ini</h3>
                </div>

                <form class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-on-surface-variant mb-2 ml-1">Pilih Produk</label>
                        <div class="relative">
                            <select class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-0 focus:border-b-2 focus:border-primary transition-all appearance-none outline-none">
                                <option disabled selected>Pilih varietas sayur...</option>
                                <option>Bayam Organik</option>
                                <option>Cabai Rawit Merah</option>
                                <option>Kangkung Hidroponik</option>
                                <option>Tomat Cherry</option>
                                <option>Selada Keriting</option>
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant" data-icon="expand_more">expand_more</span>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-on-surface-variant mb-2 ml-1">Jumlah (kg/ikat)</label>
                        <div class="relative">
                            <input type="number" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-0 focus:border-b-2 focus:border-primary transition-all outline-none" placeholder="Contoh: 5">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-xs font-bold">KG</span>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="button" class="w-full bg-gradient-to-br from-primary to-primary-container text-white py-4 rounded-full font-bold shadow-md hover:scale-[1.01] transition-transform active:scale-95">
                            Simpan Penjualan
                        </button>
                        <p class="text-[10px] text-center mt-3 text-on-surface-variant uppercase tracking-widest font-bold">Data akan tercatat real-time</p>
                    </div>
                </form>
            </div>
        </section>

        <!-- History Table Card -->
        <section class="lg:col-span-2">
            <div class="bg-surface-container-lowest rounded-xl shadow-[0_12px_40px_rgba(25,28,30,0.06)] overflow-hidden flex flex-col h-full">
                <!-- Table Filter Header -->
                <div class="p-6 bg-surface-container-low/50 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <h3 class="text-lg font-bold font-headline">Daftar Transaksi</h3>
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider hidden sm:block">Filter Periode:</span>
                        <div class="relative flex-1 sm:flex-none">
                            <input type="date" class="bg-white border-none rounded-full px-4 py-2 text-xs font-medium ring-1 ring-outline-variant/20 focus:ring-2 focus:ring-primary/20 outline-none">
                        </div>
                    </div>
                </div>

                <div class="flex-1 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low/30">
                                <th class="px-8 py-5 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Tanggal</th>
                                <th class="px-8 py-5 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-center">Total Item</th>
                                <th class="px-8 py-5 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-right">Total Terjual (Rp)</th>
                                <th class="px-8 py-5 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="flex flex-col">
                                        <span class="font-headline font-bold text-on-surface">14 Jan 2026</span>
                                        <span class="text-[10px] text-on-surface-variant uppercase">Selasa</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <span class="bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full text-xs font-bold">12 Varietas</span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <span class="font-headline font-extrabold text-on-surface">Rp 2.450.000</span>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <button class="text-primary hover:bg-primary/10 p-2 rounded-full transition-colors">
                                        <span class="material-symbols-outlined" data-icon="visibility">visibility</span>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
