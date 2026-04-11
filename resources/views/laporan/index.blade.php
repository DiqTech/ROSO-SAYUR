@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-8">
    <!-- Title & Action Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight text-on-surface font-headline mb-2">Laporan Rekapitulasi</h2>
            <p class="text-on-surface-variant text-lg">Evaluasi akurasi sistem (MAPE) dan export dokumen cetak untuk keperluan pelaporan.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('laporan.pdf') }}"
                class="bg-surface-container-lowest border border-outline-variant/30 text-on-surface px-6 py-2.5 rounded-full font-bold flex items-center gap-2 hover:bg-surface-container-low transition-colors shadow-sm">
                <span class="material-symbols-outlined text-[20px]">description</span>
                Cetak PDF
            </a>
            <a href="{{ route('laporan.excel') }}"
                class="bg-[#217346] text-white px-6 py-2.5 rounded-full font-bold flex items-center gap-2 hover:bg-[#1e663e] shadow-[0_8px_16px_rgba(33,115,70,0.2)] hover:scale-[1.02] active:scale-95 transition-all">
                <span class="material-symbols-outlined text-[20px]">table_view</span>
                Export Excel
            </a>
        </div>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
    <div class="bg-primary-fixed/30 border border-primary/20 text-primary px-6 py-4 rounded-2xl flex items-center gap-3">
        <span class="material-symbols-outlined">check_circle</span>
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Main Analysis Column -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Evaluasi Akurasi (MAPE) Card -->
            <section class="bg-surface-container-lowest rounded-3xl p-8 shadow-[0_12px_40px_rgba(25,28,30,0.04)] border border-outline-variant/10">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-bold font-headline text-on-surface">Tingkat Akurasi Sistem (MAPE)</h3>
                        <p class="text-xs text-on-surface-variant font-medium mt-1">Mean Absolute Percentage Error — keseluruhan data evaluasi</p>
                    </div>
                </div>

                <!-- MAPE Value Presentation -->
                @php
                    $mapeValue   = (float) $mape;
                    $accuracy    = max(0, 100 - $mapeValue);
                    $circumference = 251.2;
                    $offset      = $circumference * (1 - ($accuracy / 100));
                    $mapeColor   = $mapeValue < 10 ? 'text-primary' : ($mapeValue <= 20 ? 'text-secondary' : 'text-error');
                    $mapeLabel   = $mapeValue < 10 ? 'Sangat Akurat' : ($mapeValue <= 20 ? 'Akurasi Baik' : 'Perlu Ditinjau');
                    $mapeRingColor = $mapeValue < 10 ? 'text-primary' : ($mapeValue <= 20 ? 'text-secondary' : 'text-error');
                @endphp
                <div class="flex flex-col sm:flex-row items-center gap-8 mb-8 p-6 bg-surface-container-low rounded-2xl">
                    <div class="relative w-32 h-32 flex-shrink-0 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                            <circle class="text-slate-200 stroke-current" cx="50" cy="50" r="40" stroke-width="8" fill="transparent"></circle>
                            <circle class="{{ $mapeRingColor }} stroke-current" cx="50" cy="50" r="40" stroke-width="8"
                                fill="transparent"
                                stroke-dasharray="{{ $circumference }}"
                                stroke-dashoffset="{{ $offset }}"
                                stroke-linecap="round"></circle>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-3xl font-extrabold font-headline {{ $mapeColor }}">
                                {{ number_format($mapeValue, 1) }}<span class="text-lg">%</span>
                            </span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase">MAPE</span>
                        </div>
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-primary-fixed text-on-primary-fixed rounded-full text-xs font-bold mb-3">
                            <span class="material-symbols-outlined text-[14px]">verified</span>
                            {{ $mapeLabel }}
                            @if($mapeValue < 10) (&lt; 10%)
                            @elseif($mapeValue <= 20) (10–20%)
                            @else (&gt; 20%)
                            @endif
                        </div>
                        <p class="text-sm text-on-surface leading-relaxed">
                            @if($totalData > 0)
                                Akurasi prediksi Fuzzy Tsukamoto berdasarkan <strong>{{ $totalData }}</strong> data evaluasi.
                                Tingkat error rata-rata: <strong>{{ number_format($mapeValue, 2) }}%</strong>.
                                @if($mapeValue < 10)
                                    Sistem berjalan sangat akurat dan dapat diandalkan untuk pengambilan keputusan stok.
                                @elseif($mapeValue <= 20)
                                    Sistem berjalan dengan baik. Terus tambahkan data untuk meningkatkan akurasi.
                                @else
                                    Error cukup tinggi. Periksa kembali data input dan parameter fuzzy.
                                @endif
                            @else
                                Belum ada data evaluasi tersedia. Jalankan prediksi dan bandingkan hasilnya dengan penjualan aktual.
                            @endif
                        </p>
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
                                <th class="py-3 text-right">Error |A–P|</th>
                                <th class="py-3 text-right">% APE</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-container-low/50 font-medium">
                            @forelse($evaluasis as $ev)
                            @php
                                $ape = $ev->actual > 0 ? ($ev->mape ?? abs($ev->actual - $ev->prediksi) / $ev->actual * 100) : 0;
                            @endphp
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-4 font-semibold text-on-surface">{{ $ev->produk->nama ?? '-' }}</td>
                                <td class="py-4 text-right text-slate-500">{{ number_format($ev->prediksi, 0, ',', '.') }}</td>
                                <td class="py-4 text-right text-on-surface font-bold">{{ number_format($ev->actual, 0, ',', '.') }}</td>
                                <td class="py-4 text-right text-slate-500">{{ number_format(abs($ev->actual - $ev->prediksi), 0, ',', '.') }}</td>
                                <td class="py-4 text-right font-bold {{ $ape > 20 ? 'text-error' : ($ape > 10 ? 'text-secondary' : 'text-primary') }}">
                                    {{ number_format($ape, 2) }}%
                                    @if($ape > 20)
                                    <span class="material-symbols-outlined text-[12px] text-error align-middle ml-1">warning</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-400">
                                    <span class="material-symbols-outlined text-4xl mb-2 block">analytics</span>
                                    Belum ada data evaluasi. Data evaluasi terbentuk setelah prediksi dibandingkan dengan penjualan aktual.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        @if($totalData > 0)
                        <tfoot>
                            <tr class="border-t-2 border-slate-200 bg-surface-container-low/50">
                                <td class="py-3 font-bold text-on-surface">Rata-rata MAPE</td>
                                <td colspan="3"></td>
                                <td class="py-3 text-right font-extrabold {{ $mapeColor }}">{{ number_format($mapeValue, 2) }}%</td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>

                <!-- Pagination -->
                @if($evaluasis->hasPages())
                <div class="mt-6 border-t border-slate-100 pt-6">
                    {{ $evaluasis->links() }}
                </div>
                @endif
            </section>
        </div>

        <!-- Sidebar Summary -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Ringkasan Stok -->
            <div class="bg-surface-container-lowest rounded-3xl p-6 shadow-[0_12px_40px_rgba(25,28,30,0.04)] border border-outline-variant/10">
                <h3 class="font-bold font-headline text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">summarize</span>
                    Ringkasan Laporan
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm py-2 border-b border-slate-100">
                        <span class="text-on-surface-variant">Total Data Evaluasi</span>
                        <span class="font-bold text-on-surface">{{ $totalData }}</span>
                    </div>
                    <div class="flex justify-between text-sm py-2 border-b border-slate-100">
                        <span class="text-on-surface-variant">MAPE Rata-rata</span>
                        <span class="font-bold {{ $mapeColor }}">{{ number_format($mapeValue, 2) }}%</span>
                    </div>
                    <div class="flex justify-between text-sm py-2 border-b border-slate-100">
                        <span class="text-on-surface-variant">Tingkat Akurasi</span>
                        <span class="font-bold text-primary">{{ number_format($accuracy, 1) }}%</span>
                    </div>
                    <div class="flex justify-between text-sm py-2">
                        <span class="text-on-surface-variant">Status Sistem</span>
                        <span class="font-bold text-xs px-2 py-1 rounded-full
                            @if($mapeValue < 10) bg-primary-fixed text-on-primary-fixed
                            @elseif($mapeValue <= 20) bg-secondary-container text-on-secondary-container
                            @else bg-error-container text-on-error-container @endif">
                            {{ $mapeLabel }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Panduan MAPE -->
            <div class="bg-surface-container-lowest rounded-3xl p-6 shadow-[0_12px_40px_rgba(25,28,30,0.04)] border border-outline-variant/10">
                <h3 class="font-bold font-headline text-on-surface mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">help</span>
                    Panduan Interpretasi MAPE
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center gap-3 p-3 bg-primary-fixed/20 rounded-xl">
                        <span class="w-3 h-3 rounded-full bg-primary flex-shrink-0"></span>
                        <div>
                            <p class="text-xs font-bold text-primary">&lt; 10% — Sangat Akurat</p>
                            <p class="text-[10px] text-on-surface-variant">Prediksi sangat andal</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-secondary-container/30 rounded-xl">
                        <span class="w-3 h-3 rounded-full bg-secondary flex-shrink-0"></span>
                        <div>
                            <p class="text-xs font-bold text-secondary">10–20% — Akurasi Baik</p>
                            <p class="text-[10px] text-on-surface-variant">Masih dapat digunakan</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-error-container/30 rounded-xl">
                        <span class="w-3 h-3 rounded-full bg-error flex-shrink-0"></span>
                        <div>
                            <p class="text-xs font-bold text-error">&gt; 20% — Perlu Ditinjau</p>
                            <p class="text-[10px] text-on-surface-variant">Cek data dan parameter</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="space-y-3">
                <a href="{{ route('laporan.pdf') }}"
                    class="w-full flex items-center gap-3 bg-surface-container-lowest border border-outline-variant/30 text-on-surface px-5 py-3 rounded-2xl font-bold text-sm hover:bg-surface-container-low transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-error">picture_as_pdf</span>
                    Download PDF Laporan
                </a>
                <a href="{{ route('laporan.excel') }}"
                    class="w-full flex items-center gap-3 bg-surface-container-lowest border border-outline-variant/30 text-on-surface px-5 py-3 rounded-2xl font-bold text-sm hover:bg-surface-container-low transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[#217346]">table_view</span>
                    Download Excel Laporan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
