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
        <a href="{{ route('laporan.excel') }}" class="bg-gradient-to-br from-primary to-primary-container text-white px-8 py-3 rounded-full font-semibold flex items-center gap-2 hover:scale-[1.02] transition-transform active:scale-95 shadow-lg shadow-primary/10">
            <span class="material-symbols-outlined">download</span>
            Export Excel
        </a>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
    <div class="bg-primary-fixed/30 border border-primary/20 text-primary px-6 py-4 rounded-2xl flex items-center gap-3">
        <span class="material-symbols-outlined">check_circle</span>
        {{ session('success') }}
    </div>
    @endif
    @if($errors->any())
    <div class="bg-error-container/40 border border-error/20 text-on-error-container px-6 py-4 rounded-2xl">
        <ul class="list-disc list-inside text-sm space-y-1">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Bento Grid Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Input Penjualan Card -->
        <section class="lg:col-span-1" id="form-penjualan">
            <div class="bg-surface-container-lowest rounded-xl p-8 shadow-[0_12px_40px_rgba(25,28,30,0.06)] h-full">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
                        <span class="material-symbols-outlined">add_task</span>
                    </div>
                    <h3 class="text-xl font-bold font-headline">Input Penjualan Hari Ini</h3>
                </div>

                <form method="POST" action="{{ route('penjualan.store') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-on-surface-variant mb-2 ml-1">Pilih Produk</label>
                        <div class="relative">
                            <select name="produk_id" required class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-0 focus:border-b-2 focus:border-primary transition-all appearance-none outline-none">
                                <option value="" disabled selected>Pilih varietas sayur...</option>
                                @foreach($produks as $produk)
                                <option value="{{ $produk->id }}">{{ $produk->nama }} (Stok: {{ $produk->stok }} {{ $produk->satuan }})</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant">expand_more</span>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-on-surface-variant mb-2 ml-1">Jumlah Terjual</label>
                        <div class="relative">
                            <input type="number" name="qty" required step="0.1" min="0.1" placeholder="Contoh: 5"
                                class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-0 focus:border-b-2 focus:border-primary transition-all outline-none">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-xs font-bold">QTY</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-on-surface-variant mb-2 ml-1">Harga Satuan (Rp) <span class="text-xs font-normal">(opsional)</span></label>
                        <div class="relative">
                            <input type="number" name="harga" step="100" min="0" placeholder="0"
                                class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-0 focus:border-b-2 focus:border-primary transition-all outline-none">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant text-xs font-bold">Rp</span>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full bg-gradient-to-br from-primary to-primary-container text-white py-4 rounded-full font-bold shadow-md hover:scale-[1.01] transition-transform active:scale-95">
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
                    <form method="GET" action="{{ route('penjualan.index') }}" class="flex items-center gap-3 w-full sm:w-auto">
                        <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider hidden sm:block">Filter:</span>
                        <div class="relative flex-1 sm:flex-none">
                            <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                                class="bg-white border-none rounded-full px-4 py-2 text-xs font-medium ring-1 ring-outline-variant/20 focus:ring-2 focus:ring-primary/20 outline-none">
                        </div>
                        <button type="submit" class="bg-primary text-white px-4 py-2 rounded-full text-xs font-bold hover:opacity-90">Filter</button>
                        @if(request('tanggal'))
                        <a href="{{ route('penjualan.index') }}" class="text-xs text-slate-500 hover:text-error">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="flex-1 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low/30">
                                <th class="px-8 py-5 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Tanggal</th>
                                <th class="px-8 py-5 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-center">Item Terjual</th>
                                <th class="px-8 py-5 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-right">Total Nilai (Rp)</th>
                                <th class="px-8 py-5 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-center">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($riwayat as $transaksi)
                            @php
                                $totalQty   = $transaksi->details->sum('qty');
                                $totalNilai = $transaksi->details->sum(fn($d) => $d->qty * $d->harga);
                            @endphp
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="flex flex-col">
                                        <span class="font-headline font-bold text-on-surface">
                                            {{ \Carbon\Carbon::parse($transaksi->tanggal)->translatedFormat('d M Y') }}
                                        </span>
                                        <span class="text-[10px] text-on-surface-variant uppercase">
                                            {{ \Carbon\Carbon::parse($transaksi->tanggal)->translatedFormat('l') }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <span class="bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full text-xs font-bold">
                                        {{ $transaksi->details->count() }} Item ({{ number_format($totalQty, 0, ',', '.') }} qty)
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <span class="font-headline font-extrabold text-on-surface">
                                        Rp {{ number_format($totalNilai, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <button onclick="toggleDetail('detail-{{ $transaksi->id }}')"
                                        class="text-primary hover:bg-primary/10 p-2 rounded-full transition-colors">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </button>
                                </td>
                            </tr>
                            <!-- Detail Row -->
                            <tr id="detail-{{ $transaksi->id }}" class="hidden bg-surface-container-low/30">
                                <td colspan="4" class="px-8 pb-4">
                                    <div class="space-y-2 pt-2">
                                        @foreach($transaksi->details as $detail)
                                        <div class="flex justify-between items-center text-sm py-1 border-b border-slate-100 last:border-0">
                                            <span class="font-medium text-on-surface">{{ $detail->produk->nama ?? '-' }}</span>
                                            <span class="text-on-surface-variant">{{ number_format($detail->qty, 0, ',', '.') }} {{ $detail->produk->satuan ?? '' }}
                                                @if($detail->harga > 0)
                                                × Rp {{ number_format($detail->harga, 0, ',', '.') }}
                                                = <strong>Rp {{ number_format($detail->qty * $detail->harga, 0, ',', '.') }}</strong>
                                                @endif
                                            </span>
                                        </div>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-8 py-12 text-center text-slate-400">
                                    <span class="material-symbols-outlined text-4xl mb-2 block">receipt_long</span>
                                    Belum ada data penjualan.
                                    @if(request('tanggal'))
                                    <a href="{{ route('penjualan.index') }}" class="text-primary underline ml-1">Lihat semua</a>
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($riwayat->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $riwayat->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
        </section>
    </div>
</div>

<script>
function toggleDetail(id) {
    const row = document.getElementById(id);
    row.classList.toggle('hidden');
}
</script>
@endsection
