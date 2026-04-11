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
        <!-- Tombol Proses -->
        <form method="POST" action="{{ route('prediksi.proses') }}">
            @csrf
            <button type="submit"
                class="bg-gradient-to-br from-primary to-primary-container text-white px-8 py-3.5 rounded-full font-bold shadow-[0_8px_20px_rgba(0,107,44,0.2)] hover:scale-[1.02] active:scale-95 transition-all flex items-center gap-3">
                <span class="material-symbols-outlined animate-pulse">auto_graph</span>
                Proses Prediksi Hari Ini
            </button>
        </form>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
    <div class="bg-primary-fixed/30 border border-primary/20 text-primary px-6 py-4 rounded-2xl flex items-center gap-3">
        <span class="material-symbols-outlined">check_circle</span>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-error-container/40 border border-error/20 text-on-error-container px-6 py-4 rounded-2xl flex items-center gap-3">
        <span class="material-symbols-outlined">error</span>
        {{ session('error') }}
    </div>
    @endif

    <!-- Main Content Area -->
    <div class="space-y-8">

        <!-- Tabel Hasil Prediksi (Atas) -->
        <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-[0_12px_40px_rgba(25,28,30,0.04)]">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h3 class="text-xl font-bold font-headline text-on-surface">Rekomendasi Keputusan Stok</h3>
                    <p class="text-xs text-on-surface-variant font-medium mt-1">
                        Prediksi untuk: <strong>{{ \Carbon\Carbon::tomorrow()->translatedFormat('l, d M Y') }}</strong>
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" style="min-width:820px">
                    <thead>
                        <tr class="border-b-2 border-surface-container-low">
                            <th class="py-3 pr-2 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Produk</th>
                            <th class="py-3 px-2 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-center">Permintaan</th>
                            <th class="py-3 px-2 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-center">Penjualan</th>
                            <th class="py-3 px-2 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-center">Stok Saat Ini</th>
                            <th class="py-3 px-2 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-center">Prediksi Besok</th>
                            <th class="py-3 px-2 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-center">Status</th>
                            <th class="py-3 pl-2 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-right">Rekomendasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-low/50">
                        @forelse($prediksis as $pred)
                        @php
                            $isKurang   = $pred->status === 'Kurang';
                            $isBerlebih = $pred->status === 'Berlebih';
                            $isAman     = $pred->status === 'Aman';

                            $stokSaatIni = $pred->produk->stok ?? 0;
                            $prediksi    = round($pred->hasil_prediksi);
                            $satuan      = $pred->produk->satuan ?? '';
                            $selisih     = max(0, $prediksi - $stokSaatIni);

                            // Rekomendasi teks
                            if ($isKurang) {
                                $rekLabel = 'Tambah ' . $selisih . ' ' . $satuan;
                                $rekIcon  = 'add_shopping_cart';
                            } elseif ($isBerlebih) {
                                $rekLabel = 'Kurangi Pembelian';
                                $rekIcon  = 'remove_shopping_cart';
                            } else {
                                $rekLabel = 'Pertahankan Stok';
                                $rekIcon  = 'check_circle';
                            }
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors group {{ $isKurang ? 'border-l-4 border-error' : ($isBerlebih ? 'border-l-4 border-blue-400' : '') }}">
                            <!-- Produk -->
                            <td class="py-4 pr-2 {{ ($isKurang || $isBerlebih) ? 'pl-3' : '' }}">
                                <div class="flex items-center gap-3">
                                    <div class="bg-surface-container-low w-10 h-10 rounded-xl flex items-center justify-center text-xl group-hover:scale-110 transition-transform flex-shrink-0">🌿</div>
                                    <div>
                                        <p class="font-bold font-headline text-on-surface text-sm leading-tight">
                                            {{ $pred->produk->nama ?? '-' }}
                                        </p>
                                        <p class="text-[10px] text-on-surface-variant/70">
                                            Min: {{ $pred->produk->stok_minimum ?? 0 }} {{ $satuan }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Permintaan -->
                            <td class="py-4 px-2 text-center">
                                @if(($pred->permintaan_qty ?? 0) > 0)
                                    <span class="font-semibold text-on-surface">{{ number_format($pred->permintaan_qty, 0, ',', '.') }}</span>
                                    <span class="text-xs text-on-surface-variant"> {{ $satuan }}</span>
                                @else
                                    <span class="text-xs text-on-surface-variant/50 italic">—</span>
                                @endif
                            </td>

                            <!-- Penjualan -->
                            <td class="py-4 px-2 text-center">
                                @if(($pred->penjualan_qty ?? 0) > 0)
                                    <span class="font-semibold text-on-surface">{{ number_format($pred->penjualan_qty, 0, ',', '.') }}</span>
                                    <span class="text-xs text-on-surface-variant"> {{ $satuan }}</span>
                                @else
                                    <span class="inline-flex items-center gap-1 text-xs text-amber-600 italic">
                                        <span class="material-symbols-outlined text-[13px]">info</span>avg
                                    </span>
                                @endif
                            </td>

                            <!-- Stok Saat Ini -->
                            <td class="py-4 px-2 text-center">
                                <span class="font-bold {{ $isKurang ? 'text-error' : 'text-on-surface' }}">
                                    {{ $stokSaatIni }}
                                </span>
                                <span class="text-xs text-on-surface-variant"> {{ $satuan }}</span>
                            </td>

                            <!-- Prediksi Besok -->
                            <td class="py-4 px-2 text-center">
                                <span class="font-bold text-lg {{ $isKurang ? 'text-error' : ($isBerlebih ? 'text-blue-500' : 'text-primary') }}">
                                    {{ number_format($pred->hasil_prediksi, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-on-surface-variant"> {{ $satuan }}</span>
                            </td>

                            <!-- Status Badge -->
                            <td class="py-4 px-2 text-center">
                                @if($isKurang)
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold border border-red-200">
                                    <span class="material-symbols-outlined text-[13px]">warning</span>Kurang
                                </span>
                                @elseif($isBerlebih)
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold border border-blue-200">
                                    <span class="material-symbols-outlined text-[13px]">inventory_2</span>Berlebih
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold border border-green-200">
                                    <span class="material-symbols-outlined text-[13px]">check_circle</span>Aman
                                </span>
                                @endif
                            </td>

                            <!-- Rekomendasi -->
                            <td class="py-4 pl-2 text-right">
                                @if($isKurang)
                                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-error-container text-on-error-container text-xs font-bold">
                                    <span class="material-symbols-outlined text-[15px]">{{ $rekIcon }}</span>
                                    {{ $rekLabel }}
                                </div>
                                @elseif($isBerlebih)
                                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-blue-100 text-blue-800 text-xs font-bold">
                                    <span class="material-symbols-outlined text-[15px]">{{ $rekIcon }}</span>
                                    {{ $rekLabel }}
                                </div>
                                @else
                                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-primary-fixed/20 text-primary text-xs font-bold">
                                    <span class="material-symbols-outlined text-[15px]">{{ $rekIcon }}</span>
                                    {{ $rekLabel }}
                                </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-16 text-center">
                                <span class="material-symbols-outlined text-5xl text-slate-300 mb-3 block">online_prediction</span>
                                <p class="text-slate-400 font-medium">Belum ada hasil prediksi untuk besok.</p>
                                <p class="text-sm text-slate-400 mt-1">Klik <strong>"Proses Prediksi Hari Ini"</strong> untuk menjalankan kalkulasi Fuzzy Tsukamoto.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            @if($prediksis->hasPages())
            <div class="mt-6 flex items-center justify-between border-t border-surface-container-low pt-4">
                <p class="text-xs font-medium text-on-surface-variant">
                    Menampilkan {{ $prediksis->firstItem() }}&ndash;{{ $prediksis->lastItem() }} dari {{ $prediksis->total() }} produk
                </p>
                <div class="flex items-center gap-1">
                    {{ $prediksis->links() }}
                </div>
            </div>
            @endif

            @if($prediksis->total() > 0)
            <!-- Keterangan kolom -->
            <div class="mt-4 flex gap-4 text-[10px] text-on-surface-variant/70">
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[12px] text-amber-600">info</span> <em>avg</em> = menggunakan rata-rata penjualan historis (tidak ada data hari ini)</span>
                <span class="flex items-center gap-1"><span>—</span> = tidak ada input permintaan hari ini</span>
            </div>

            <!-- Summary insight -->
            @php
                $jmlKurang   = $summaryKurang;
                $jmlAman     = $summaryAman;
                $jmlBerlebih = $summaryBerlebih;
            @endphp
            <div class="mt-6 p-4 bg-primary-container/10 rounded-2xl border border-primary/20 flex gap-4 items-start">
                <span class="material-symbols-outlined text-primary mt-1">lightbulb</span>
                <div>
                    <h4 class="font-bold text-on-surface text-sm mb-1">Insight Prediksi Besok</h4>
                    <p class="text-sm text-on-surface-variant leading-relaxed">
                        Dari <strong>{{ $prediksis->total() }}</strong> produk:
                        <span class="text-green-600 font-semibold">{{ $jmlAman }} Aman</span>,
                        <span class="text-blue-600 font-semibold">{{ $jmlBerlebih }} Berlebih</span>,
                        <span class="text-error font-semibold">{{ $jmlKurang }} Perlu Restock</span>.
                        @if($jmlKurang > 0)
                        Segera lakukan pembelian stok untuk produk yang kurang sebelum besok pagi.
                        @else
                        Stok terpantau dalam kondisi baik untuk esok hari.
                        @endif
                    </p>
                </div>
            </div>
            @endif
        </div>

        <!-- Detail Panel (Bawah) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-surface-container-lowest rounded-3xl p-6 shadow-[0_12px_40px_rgba(25,28,30,0.04)] border border-outline-variant/30 relative overflow-hidden">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-primary-container/10 rounded-full blur-2xl"></div>

                <div class="relative z-10">
                    <h3 class="font-bold font-headline text-on-surface mb-1">Cara Kerja Prediksi</h3>
                    <p class="text-[10px] text-on-surface-variant uppercase tracking-widest font-bold mb-6">Metode Fuzzy Tsukamoto</p>

                    <div class="space-y-3 mb-6">
                        <div class="bg-surface-container-low p-3 rounded-xl">
                            <p class="text-[9px] text-slate-500 font-bold uppercase tracking-wider mb-1">Input Variabel</p>
                            <p class="text-sm font-medium text-on-surface">📊 Penjualan Hari Ini</p>
                            <p class="text-[10px] text-on-surface-variant/70 mt-0.5">Fallback: rata-rata penjualan/hari jika data kosong</p>
                        </div>
                        <div class="bg-surface-container-low p-3 rounded-xl">
                            <p class="text-[9px] text-slate-500 font-bold uppercase tracking-wider mb-1">Input Variabel</p>
                            <p class="text-sm font-medium text-on-surface">🛒 Permintaan Hari Ini</p>
                            <p class="text-[10px] text-on-surface-variant/70 mt-0.5">Dari input Telegram. Jika tidak ada → <strong>0 (murni)</strong></p>
                        </div>
                        <div class="bg-surface-container-low p-3 rounded-xl">
                            <p class="text-[9px] text-slate-500 font-bold uppercase tracking-wider mb-1">Output</p>
                            <p class="text-sm font-medium text-on-surface">📦 Prediksi Stok Besok (Z)</p>
                        </div>
                    </div>

                    <!-- Status legend -->
                    <h4 class="text-xs font-bold text-on-surface-variant mb-3">Keterangan Status:</h4>
                    <div class="space-y-2 mb-6">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-green-100 text-green-700 text-[10px] font-bold border border-green-200">
                                <span class="material-symbols-outlined text-[10px]">check_circle</span>Aman
                            </span>
                            <span class="text-[10px] text-on-surface-variant">Stok mencukupi prediksi</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-red-100 text-red-700 text-[10px] font-bold border border-red-200">
                                <span class="material-symbols-outlined text-[10px]">warning</span>Kurang
                            </span>
                            <span class="text-[10px] text-on-surface-variant">Stok di bawah min / prediksi</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 text-[10px] font-bold border border-blue-200">
                                <span class="material-symbols-outlined text-[10px]">inventory_2</span>Berlebih
                            </span>
                            <span class="text-[10px] text-on-surface-variant">Stok jauh melebihi prediksi</span>
                        </div>
                    </div>

                    <h4 class="text-xs font-bold text-on-surface-variant mb-3">Formula Defuzzifikasi:</h4>
                    <div class="bg-slate-900 rounded-2xl p-4 text-center font-mono text-green-400 text-sm">
                        Z = Σ(αᵢ × zᵢ) / Σαᵢ
                    </div>
                    <p class="text-[10px] text-center mt-3 text-slate-400">9 aturan fuzzy digunakan dalam kalkulasi</p>

                    <!-- Status summary counter -->
                    @if($prediksis->total() > 0)
                    <div class="mt-6 grid grid-cols-3 gap-2">
                        <div class="bg-green-50 rounded-xl p-3 text-center border border-green-100">
                            <p class="text-xl font-bold text-green-600">{{ $summaryAman }}</p>
                            <p class="text-[9px] text-green-600 font-bold uppercase">Aman</p>
                        </div>
                        <div class="bg-red-50 rounded-xl p-3 text-center border border-red-100">
                            <p class="text-xl font-bold text-red-600">{{ $summaryKurang }}</p>
                            <p class="text-[9px] text-red-600 font-bold uppercase">Kurang</p>
                        </div>
                        <div class="bg-blue-50 rounded-xl p-3 text-center border border-blue-100">
                            <p class="text-xl font-bold text-blue-600">{{ $summaryBerlebih }}</p>
                            <p class="text-[9px] text-blue-600 font-bold uppercase">Berlebih</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Link ke laporan -->
            <div class="flex flex-col justify-center gap-4">
                <div class="bg-primary-container/10 p-6 rounded-3xl border border-primary/20 text-center">
                    <span class="material-symbols-outlined text-4xl text-primary mb-3">data_check</span>
                    <h4 class="font-bold text-on-surface mb-2">Evaluasi Akurasi</h4>
                    <p class="text-sm text-on-surface-variant mb-4">Sistem terus belajar dan membandingkan prediksi hari sebelumnya dengan penjualan aktual untuk mengukur tingkat error (MAPE).</p>
                    <a href="{{ route('laporan.index') }}"
                        class="inline-block w-full bg-slate-100 text-slate-600 py-3 rounded-full text-sm font-bold border border-slate-200 hover:bg-slate-200 transition-colors">
                        Lihat Laporan Akurasi MAPE →
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
