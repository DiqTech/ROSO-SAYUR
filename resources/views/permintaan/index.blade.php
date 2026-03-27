@extends('layouts.app')

@section('title', 'Input Permintaan')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight text-on-surface font-headline mb-2">Input Permintaan</h2>
            <p class="text-on-surface-variant text-lg">Catat permintaan pelanggan untuk dianalisis oleh sistem prediksi Fuzzy Tsukamoto besok hari.</p>
        </div>
    </div>

    <div class="bg-surface-container-lowest rounded-xl p-8 shadow-[0_12px_40px_rgba(25,28,30,0.06)] h-full">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed">
                <span class="material-symbols-outlined" data-icon="add_shopping_cart">add_shopping_cart</span>
            </div>
            <h3 class="text-xl font-bold font-headline">Form Permintaan Manual</h3>
        </div>

        <form class="space-y-6 max-w-lg">
            <div>
                <label class="block text-sm font-semibold text-on-surface-variant mb-2 ml-1">Tanggal Permintaan</label>
                <input type="date" value="{{ date('Y-m-d') }}" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-0 focus:border-b-2 focus:border-primary transition-all outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-on-surface-variant mb-2 ml-1">Pilih Produk</label>
                <div class="relative">
                    <select class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-0 focus:border-b-2 focus:border-primary transition-all appearance-none outline-none">
                        <option disabled selected>Pilih varietas sayur...</option>
                        <option>Bayam Organik</option>
                        <option>Cabai Rawit Merah</option>
                        <option>Kangkung Hidroponik</option>
                        <option>Tomat Cherry</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant" data-icon="expand_more">expand_more</span>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-on-surface-variant mb-2 ml-1">Jumlah Diminta</label>
                <div class="relative">
                    <input type="number" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm focus:ring-0 focus:border-b-2 focus:border-primary transition-all outline-none" placeholder="Contoh: 15">
                </div>
            </div>

            <div class="pt-4 flex gap-4">
                <button type="button" class="flex-1 bg-gradient-to-br from-primary to-primary-container text-white py-3 rounded-full font-bold shadow-md hover:scale-[1.01] transition-transform active:scale-95">
                    Simpan Permintaan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
