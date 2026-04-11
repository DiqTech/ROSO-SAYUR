@extends('layouts.app')

@section('title', 'Input Permintaan (Via Telegram)')

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-8" x-data="{ detailModalOpen: false, activeDetails: [] }">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight text-on-surface font-headline mb-2">Input Permintaan <span class="text-primary">(Via Telegram)</span></h2>
            <p class="text-on-surface-variant text-lg">Melihat status input dari Telegram & riwayat permintaan harian</p>
        </div>
    </div>

    <!-- Flash Message -->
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column: Status & Data Hari ini -->
        <div class="space-y-6 lg:col-span-1">
            <!-- Card: Status Input -->
            <div class="{{ $statusWarna }} rounded-2xl p-6 border border-current/10 shadow-sm relative overflow-hidden flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-white/50 backdrop-blur-sm flex items-center justify-center font-bold text-xl shrink-0">
                    @if($statusInput == 'Diterima') ✅
                    @elseif($statusInput == 'Terlambat') ⚠️
                    @else ⌛
                    @endif
                </div>
                <div>
                    <h3 class="font-bold text-lg leading-tight mb-1">
                        @if($statusInput == 'Belum input') Belum ada input hari ini
                        @else Input hari ini {{ strtolower($statusInput) }}
                        @endif
                    </h3>
                    <p class="text-xs opacity-80 font-medium">
                        Terakhir diupdate: {{ $waktuUpdate ? $waktuUpdate->format('d F Y, H:i') . ' WIB' : '-' }}
                    </p>
                </div>
            </div>

            <!-- Card: Data Permintaan Hari Ini -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-slate-100">
                <h4 class="font-bold font-headline mb-4 pb-4 border-b border-slate-100">
                    Data Permintaan - {{ \Carbon\Carbon::now()->format('d M Y') }}
                </h4>
                
                <div class="bg-slate-50 rounded-xl p-4 font-mono text-sm text-slate-700 min-h-[120px]">
                    @forelse($hariIni as $item)
                        <p>{{ $item->produk->nama ?? '-' }}: {{ number_format($item->qty, 0, ',', '.') }} {{ $item->produk->satuan ?? '-' }}</p>
                    @empty
                        <p class="text-slate-400 italic">Belum ada data masuk dari Telegram.</p>
                    @endforelse
                </div>

                <div class="mt-6 flex flex-col gap-3">
                    <form action="{{ route('permintaan.reminder') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-[#0088cc] hover:bg-[#0077b5] text-white py-3 rounded-xl font-bold flex items-center justify-center gap-2 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">send</span>
                            Kirim Pengingat
                        </button>
                    </form>
                    <p class="text-center text-xs text-on-surface-variant font-medium mt-1">Batas input setiap hari jam 22:00 WIB</p>
                </div>
            </div>
        </div>

        <!-- Right Column: Riwayat Permintaan -->
        <div class="lg:col-span-2">
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-slate-100 flex flex-col h-full overflow-hidden">
                <div class="p-6 bg-surface-container-low/50">
                    <h3 class="text-lg font-bold font-headline">Table: Riwayat Permintaan</h3>
                </div>

                <div class="flex-1 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low/30">
                                <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-widest">Tanggal</th>
                                <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-center">Status</th>
                                <th class="px-6 py-4 text-xs font-bold text-on-surface-variant uppercase tracking-widest text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($riwayatTanggal as $item)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <span class="font-medium text-on-surface">
                                        {{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('d M Y') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($item['status'] == 'Diterima')
                                    <span class="bg-primary-container/20 text-primary px-3 py-1 rounded-full text-xs font-bold border border-primary/20">Diterima</span>
                                    @else
                                    <span class="bg-error-container/40 text-error px-3 py-1 rounded-full text-xs font-bold border border-error/20">Terlambat</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button @click="detailModalOpen = true; activeDetails = {{ json_encode($item['details']) }}"
                                            class="text-primary hover:bg-primary-container/20 p-2 rounded-lg transition-colors flex items-center justify-end w-full group">
                                        <span class="material-symbols-outlined text-lg">visibility</span>
                                        <span class="text-xs font-bold ml-1 opacity-0 group-hover:opacity-100 transition-opacity">Detail</span>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-slate-400">
                                    Belum ada catatan riwayat permintaan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($riwayatTanggal->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $riwayatTanggal->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- AlpineJS Modal for Details -->
    <template x-teleport="body">
        <div x-show="detailModalOpen" style="display: none" class="fixed inset-0 z-50 flex items-center justify-center">
            <!-- Modal Backdrop -->
            <div x-show="detailModalOpen" x-transition.opacity class="fixed inset-0 bg-black/40 backdrop-blur-sm" @click="detailModalOpen = false"></div>
            
            <!-- Modal Content -->
            <div x-show="detailModalOpen" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 scale-95"
                 class="relative bg-surface-container-lowest w-full max-w-md mx-auto rounded-3xl shadow-2xl flex flex-col max-h-[80vh] m-4 overflow-hidden">
                 
                 <!-- Modal Header -->
                 <div class="px-6 py-4 border-b border-surface-container-low flex items-center justify-between bg-surface-container-low/30">
                     <h3 class="text-lg font-bold font-headline text-on-surface">Detail Permintaan</h3>
                     <button @click="detailModalOpen = false" class="text-on-surface-variant hover:text-error transition-colors p-1 rounded-full hover:bg-error-container/50">
                         <span class="material-symbols-outlined">close</span>
                     </button>
                 </div>

                 <!-- Modal Body -->
                 <div class="p-6 overflow-y-auto">
                     <div class="space-y-3">
                         <template x-for="(detail, index) in activeDetails" :key="index">
                             <div class="flex justify-between items-center py-2 border-b border-slate-50 last:border-0">
                                 <span class="font-medium text-sm text-on-surface" x-text="detail.produk ? detail.produk.nama : 'Produk tidak diketahui'"></span>
                                 <div class="text-right">
                                     <span class="font-bold text-sm text-primary" x-text="detail.qty"></span>
                                     <span class="text-xs text-on-surface-variant" x-text="detail.produk ? detail.produk.satuan : ''"></span>
                                 </div>
                             </div>
                         </template>
                         <template x-if="activeDetails.length === 0">
                             <p class="text-center text-sm text-slate-400 py-4">Tidak ada detail.</p>
                         </template>
                     </div>
                 </div>
                 
                 <!-- Modal Footer -->
                 <div class="px-6 py-4 bg-surface-container-low/30">
                     <button @click="detailModalOpen = false" class="w-full py-3 rounded-xl font-bold bg-surface-container-high text-on-surface hover:bg-surface-container-highest transition-colors">
                         Tutup
                     </button>
                 </div>
            </div>
        </div>
    </template>
</div>
@endsection
