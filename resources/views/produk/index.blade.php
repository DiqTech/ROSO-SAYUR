@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')
<div class="p-8 space-y-8">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight text-on-surface mb-2 font-headline">Data Produk</h2>
            <p class="text-on-surface-variant max-w-md">Kelola inventaris hasil panen Greenhouse Anda dengan presisi. Pantau stok dan kategori secara real-time.</p>
        </div>
        <button class="bg-gradient-to-br from-primary to-primary-container text-white px-6 py-3 rounded-full font-semibold flex items-center gap-2 shadow-lg shadow-green-900/10 hover:scale-[1.02] transition-transform active:scale-95">
            <span class="material-symbols-outlined" data-icon="add">add</span>
            Tambah Produk
        </button>
    </div>

    <!-- Filters Bento Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
        <div class="lg:col-span-1 bg-surface-container-lowest p-4 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col gap-2">
            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-1">Kategori</label>
            <div class="relative">
                <select class="w-full appearance-none bg-surface-container-low border-none rounded-xl py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-green-500/20 outline-none">
                    <option>Semua Kategori</option>
                    <option>Sayuran Daun</option>
                    <option>Sayuran Buah</option>
                    <option>Bumbu</option>
                    <option>Buah-buahan</option>
                </select>
                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" data-icon="expand_more">expand_more</span>
            </div>
        </div>

        <div class="lg:col-span-1 bg-surface-container-lowest p-4 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col gap-2">
            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-1">Status Stok</label>
            <div class="relative">
                <select class="w-full appearance-none bg-surface-container-low border-none rounded-xl py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-green-500/20 outline-none">
                    <option>Semua Status</option>
                    <option>Aman</option>
                    <option>Kurang</option>
                    <option>Berlebih</option>
                </select>
                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" data-icon="filter_list">filter_list</span>
            </div>
        </div>

        <div class="lg:col-span-2 bg-surface-container-low p-4 rounded-2xl flex items-center justify-between border border-outline-variant/20">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center text-primary shadow-sm">
                    <span class="material-symbols-outlined" data-icon="inventory" style="font-variation-settings: 'FILL' 1;">inventory</span>
                </div>
                <div>
                    <p class="text-2xl font-bold font-headline">142</p>
                    <p class="text-xs text-slate-500 font-medium">Total SKU Produk</p>
                </div>
            </div>
            <div class="flex gap-2">
                <span class="px-3 py-1 bg-primary-fixed text-on-primary-fixed rounded-full text-[10px] font-bold">128 Aman</span>
                <span class="px-3 py-1 bg-error-container text-on-error-container rounded-full text-[10px] font-bold">14 Kurang</span>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-surface-container-lowest rounded-[2rem] overflow-hidden shadow-[0_12px_40px_rgba(25,28,30,0.04)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low">
                        <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">No</th>
                        <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Nama Produk</th>
                        <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Kategori</th>
                        <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Satuan</th>
                        <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-right">Stok Saat Ini</th>
                        <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-right">Stok Min.</th>
                        <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-center">Status</th>
                        <th class="px-6 py-5 text-[10px] font-bold text-slate-500 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <!-- Row 1 -->
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-6 py-4 text-sm text-slate-400 font-medium">01</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-slate-100 flex-shrink-0 overflow-hidden flex items-center justify-center text-xl">🥬</div>
                                <span class="font-bold text-on-surface">Bayam Hijau Organik</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm px-3 py-1 bg-slate-100 text-slate-600 rounded-lg font-medium">Sayuran Daun</span>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-slate-600">Ikat</td>
                        <td class="px-6 py-4 text-right font-bold text-on-surface">450</td>
                        <td class="px-6 py-4 text-right text-sm text-slate-500">50</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-primary-fixed text-on-primary-fixed rounded-full text-xs font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                                    Aman
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-1">
                                <button class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-primary hover:bg-primary-container/10 transition-all">
                                    <span class="material-symbols-outlined text-[20px]" data-icon="edit">edit</span>
                                </button>
                                <button class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-error hover:bg-error-container/20 transition-all">
                                    <span class="material-symbols-outlined text-[20px]" data-icon="delete">delete</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Row 2 -->
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-6 py-4 text-sm text-slate-400 font-medium">02</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-slate-100 flex-shrink-0 overflow-hidden flex items-center justify-center text-xl">🥕</div>
                                <span class="font-bold text-on-surface">Wortel Berastagi</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm px-3 py-1 bg-slate-100 text-slate-600 rounded-lg font-medium">Sayuran Buah</span>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-slate-600">kg</td>
                        <td class="px-6 py-4 text-right font-bold text-on-surface">8</td>
                        <td class="px-6 py-4 text-right text-sm text-slate-500">20</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-error-container text-on-error-container rounded-full text-xs font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-error animate-pulse"></span>
                                    Kurang
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-1">
                                <button class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-primary hover:bg-primary-container/10 transition-all">
                                    <span class="material-symbols-outlined text-[20px]" data-icon="edit">edit</span>
                                </button>
                                <button class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-error hover:bg-error-container/20 transition-all">
                                    <span class="material-symbols-outlined text-[20px]" data-icon="delete">delete</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        <div class="px-6 py-4 bg-slate-50/50 flex items-center justify-between border-t border-slate-100">
            <p class="text-xs font-medium text-slate-500">Menampilkan 1-4 dari 142 produk</p>
            <div class="flex items-center gap-1">
                <button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-white text-slate-400 transition-all">
                    <span class="material-symbols-outlined" data-icon="chevron_left">chevron_left</span>
                </button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-primary text-white font-bold text-xs shadow-sm">1</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-white text-slate-600 font-bold text-xs transition-all">2</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-white text-slate-600 font-bold text-xs transition-all">3</button>
                <span class="px-2 text-slate-400">...</span>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-white text-slate-400 transition-all">
                    <span class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
