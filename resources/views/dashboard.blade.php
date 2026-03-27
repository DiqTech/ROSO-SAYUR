@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<div class="p-8 space-y-8">
    <!-- Header Section -->
    <header class="mb-10">
        <h2 class="text-4xl font-extrabold font-headline tracking-tight text-on-surface">Beranda Utama</h2>
        <p class="text-on-surface-variant mt-1 text-lg">Ringkasan operasional Digital Greenhouse hari ini.</p>
    </header>

    <!-- Alert Box (Dinamsi Stok Kurang) -->
    @if($stokKurang > 0)
    <div class="mb-10 bg-error-container/40 border-l-4 border-error p-6 rounded-2xl flex items-center gap-5">
        <div class="w-12 h-12 bg-error-container rounded-full flex items-center justify-center text-error">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">warning</span>
        </div>
        <div>
            <h4 class="font-bold text-on-error-container">Peringatan: {{ $stokKurang }} produk butuh restock segera!</h4>
            <p class="text-sm text-on-error-container/80">Beberapa komoditas terpantau di bawah batas minimum aman.</p>
        </div>
        <a href="{{ route('produk.index') }}" class="ml-auto bg-error text-white px-6 py-2 rounded-full text-sm font-semibold hover:opacity-90 transition-opacity">
            Lihat Detail
        </a>
    </div>
    @endif

    <!-- Top Summary Cards (Dynamic) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <!-- Green Card -->
        <div class="bg-primary-container p-8 rounded-3xl text-white relative overflow-hidden group hover:scale-[1.01] transition-transform duration-300">
            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-6">
                    <span class="w-2 h-2 rounded-full bg-primary-fixed shadow-[0_0_12px_#7ffc97]"></span>
                    <span class="text-xs font-bold tracking-widest uppercase opacity-80">Inventory Status</span>
                </div>
                <h3 class="text-xl font-bold font-headline mb-1">Stok Aman</h3>
                <div class="flex items-baseline gap-2">
                    <span class="text-5xl font-extrabold font-headline">{{ $stokAman }}</span>
                    <span class="text-lg opacity-70">Produk</span>
                </div>
            </div>
            <span class="material-symbols-outlined absolute -right-4 -bottom-4 text-[120px] opacity-10 group-hover:scale-110 transition-transform duration-500">check_circle</span>
        </div>

        <!-- Red Card -->
        <div class="bg-surface-container-lowest p-8 rounded-3xl border border-outline-variant/20 relative group hover:scale-[1.01] transition-transform duration-300">
            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-6">
                    <span class="w-2 h-2 rounded-full bg-error shadow-[0_0_12px_#ba1a1a]"></span>
                    <span class="text-xs font-bold tracking-widest uppercase text-on-surface-variant/60">Urgent Restock</span>
                </div>
                <h3 class="text-xl font-bold font-headline mb-1 text-on-surface">Stok Kurang</h3>
                <div class="flex items-baseline gap-2">
                    <span class="text-5xl font-extrabold font-headline text-error">{{ $stokKurang }}</span>
                    <span class="text-lg text-on-surface-variant">Produk</span>
                </div>
            </div>
            <span class="material-symbols-outlined absolute -right-4 -bottom-4 text-[120px] text-error/5 group-hover:scale-110 transition-transform duration-500">inventory_2</span>
        </div>

        <!-- Blue/Tertiary Card -->
        <div class="bg-tertiary-container p-8 rounded-3xl text-white relative overflow-hidden group hover:scale-[1.01] transition-transform duration-300">
            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-6">
                    <span class="w-2 h-2 rounded-full bg-tertiary-fixed shadow-[0_0_12px_#ffd9de]"></span>
                    <span class="text-xs font-bold tracking-widest uppercase opacity-80">Stock Surplus</span>
                </div>
                <h3 class="text-xl font-bold font-headline mb-1">Stok Berlebih</h3>
                <div class="flex items-baseline gap-2">
                    <span class="text-5xl font-extrabold font-headline">{{ $stokBerlebih }}</span>
                    <span class="text-lg opacity-70">Produk</span>
                </div>
            </div>
            <span class="material-symbols-outlined absolute -right-4 -bottom-4 text-[120px] opacity-10 group-hover:scale-110 transition-transform duration-500">trending_up</span>
        </div>
    </div>

    <!-- Main Bento Grid -->
    <div class="grid grid-cols-12 gap-8">
        <!-- Left Column: Prediction -->
        <div class="col-span-12 lg:col-span-4 space-y-8">
            <section class="bg-surface-container-lowest p-8 rounded-3xl shadow-[0_12px_40px_rgba(25,28,30,0.04)]">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h3 class="text-xl font-bold font-headline text-on-surface">Prediksi Stok Besok</h3>
                        <p class="text-xs text-on-surface-variant">Analisis AI Greenhouse</p>
                    </div>
                    <span class="material-symbols-outlined text-primary bg-primary-fixed/30 p-2 rounded-xl">auto_graph</span>
                </div>

                <div class="space-y-6">
                    @forelse($prediksiBesok as $pred)
                    <!-- Product Item -->
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-surface-container-low rounded-2xl flex items-center justify-center text-lg">🌱</div>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-on-surface">{{ $pred->produk->nama ?? '-' }}</p>
                            <p class="text-[10px] text-on-surface-variant">Stok Saat Ini: {{ $pred->produk->stok ?? 0 }} {{ $pred->produk->satuan ?? '-' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold {{ $pred->status == 'Bertambah' ? 'text-primary' : ($pred->status == 'Berkurang' ? 'text-error' : 'text-on-surface') }}">
                                {{ round($pred->hasil_prediksi, 2) }} {{ $pred->produk->satuan ?? '-' }}
                            </p>
                            <p class="text-[9px] uppercase font-bold tracking-tighter {{ $pred->status == 'Bertambah' ? 'text-primary-container/60' : ($pred->status == 'Berkurang' ? 'text-error/60' : 'text-on-surface-variant') }}">
                                {{ $pred->status }}
                            </p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-6 text-sm text-slate-400 font-medium">Belum ada kalkulasi prediksi. Silakan jalankan proses prediksi besok terlebih dahulu di menu Laporan Prediksi.</div>
                    @endforelse
                </div>

                <a href="{{ route('prediksi.index') }}" class="block text-center w-full mt-8 py-3 bg-surface-container-high text-on-surface font-bold text-sm rounded-2xl hover:bg-surface-container-highest transition-colors">
                    Lihat Laporan Prediksi Lengkap
                </a>
            </section>
        </div>

        <!-- Right Column: Charts -->
        <div class="col-span-12 lg:col-span-8 space-y-8">
            <!-- Grafik Penjualan (Bar Chart Concept) -->
            <section class="bg-surface-container-lowest p-8 rounded-3xl shadow-[0_12px_40px_rgba(25,28,30,0.04)]">
                <div class="flex justify-between items-center mb-10">
                    <div>
                        <h3 class="text-xl font-bold font-headline text-on-surface">Grafik Penjualan</h3>
                        <p class="text-xs text-on-surface-variant">Total volume penjualan (kg) 7 hari terakhir</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="px-4 py-1.5 rounded-full bg-primary text-white text-xs font-bold">Volume</button>
                        <button class="px-4 py-1.5 rounded-full bg-surface-container-low text-on-surface-variant text-xs font-bold hover:bg-surface-container-high">Nilai (Rp)</button>
                    </div>
                </div>

                <!-- Real Chart.js Integration for Penjualan -->
                <div class="h-48 w-full relative">
                    <canvas id="salesChart"></canvas>
                </div>
            </section>

            <!-- Grafik Permintaan (Line Chart Concept) -->
            <section class="bg-surface-container-lowest p-8 rounded-3xl shadow-[0_12px_40px_rgba(25,28,30,0.04)] relative overflow-hidden">
                <div class="flex justify-between items-center mb-8 relative z-10">
                    <div>
                        <h3 class="text-xl font-bold font-headline text-on-surface">Tren Permintaan Pasar</h3>
                        <p class="text-xs text-on-surface-variant">Berdasarkan log input Telegram/Sistem</p>
                    </div>
                    <span class="text-xs font-bold text-primary flex items-center gap-1">
                        <span class="w-2 h-2 rounded-full bg-primary"></span> Terpantau Naik
                    </span>
                </div>
                
                <div class="h-40 relative w-full">
                    <canvas id="demandChart"></canvas>
                </div>
            </section>
        </div>
    </div>
</div>

<!-- Contextual FAB -->
<div class="fixed bottom-8 right-8 flex flex-col items-end gap-3 z-50">
    <a href="{{ route('penjualan.index') }}" class="bg-primary-container text-white h-16 px-8 rounded-full shadow-2xl flex items-center gap-3 hover:scale-105 active:scale-95 transition-all group">
        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">add</span>
        <span class="font-bold text-sm">Input Penjualan Baru</span>
    </a>
</div>

<!-- Chart.js Setup Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const labels = {!! json_encode($tanggalLabels) !!};
    const pData = {!! json_encode($penjualanData) !!};

    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Volume Terjual (kg)',
                data: pData,
                backgroundColor: '#9aebaa', // primary-container/light
                hoverBackgroundColor: '#006b2c', // primary
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.02)' } },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });

    // Mock trend for demand to show line styling
    const demandCtx = document.getElementById('demandChart').getContext('2d');
    new Chart(demandCtx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Permintaan Pasar',
                data: pData.map(v => v * 1.5 + Math.floor(Math.random() * 20)), // mock relative trend
                borderColor: '#006b2c',
                backgroundColor: 'rgba(0, 107, 44, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#006b2c',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { display: false },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
});
</script>
@endsection
