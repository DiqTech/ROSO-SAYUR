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
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
            class="bg-gradient-to-br from-primary to-primary-container text-white px-6 py-3 rounded-full font-semibold flex items-center gap-2 shadow-lg shadow-green-900/10 hover:scale-[1.02] transition-transform active:scale-95">
            <span class="material-symbols-outlined">add</span>
            Tambah Produk
        </button>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
    <div class="bg-primary-fixed/30 border border-primary/20 text-primary px-6 py-4 rounded-2xl flex items-center gap-3">
        <span class="material-symbols-outlined">check_circle</span>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-error-container/40 border border-error/20 text-error px-6 py-4 rounded-2xl flex items-center gap-3">
        <span class="material-symbols-outlined">error</span>
        {{ session('error') }}
    </div>
    @endif

    <!-- Filters -->
    <form method="GET" action="{{ route('produk.index') }}" class="grid grid-cols-1 lg:grid-cols-4 gap-4">
        <div class="lg:col-span-1 bg-surface-container-lowest p-4 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col gap-2">
            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-1">Kategori</label>
            <div class="relative">
                <select name="kategori" onchange="this.form.submit()" class="w-full appearance-none bg-surface-container-low border-none rounded-xl py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-green-500/20 outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                    <option value="{{ $kat }}" {{ $kategori == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">expand_more</span>
            </div>
        </div>

        <div class="lg:col-span-1 bg-surface-container-lowest p-4 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col gap-2">
            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-1">Status Stok</label>
            <div class="relative">
                <select name="status" onchange="this.form.submit()" class="w-full appearance-none bg-surface-container-low border-none rounded-xl py-2.5 pl-4 pr-10 text-sm focus:ring-2 focus:ring-green-500/20 outline-none">
                    <option value="">Semua Status</option>
                    <option value="aman"    {{ $status == 'aman'    ? 'selected' : '' }}>Aman</option>
                    <option value="kurang"  {{ $status == 'kurang'  ? 'selected' : '' }}>Kurang</option>
                    <option value="berlebih"{{ $status == 'berlebih'? 'selected' : '' }}>Berlebih</option>
                </select>
                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">filter_list</span>
            </div>
        </div>

        <div class="lg:col-span-2 bg-surface-container-low p-4 rounded-2xl flex items-center justify-between border border-outline-variant/20">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center text-primary shadow-sm">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">inventory</span>
                </div>
                <div>
                    <p class="text-2xl font-bold font-headline">{{ $totalSku }}</p>
                    <p class="text-xs text-slate-500 font-medium">Total SKU Produk</p>
                </div>
            </div>
            <div class="flex gap-2">
                <span class="px-3 py-1 bg-primary-fixed text-on-primary-fixed rounded-full text-[10px] font-bold">{{ $totalAman }} Aman</span>
                <span class="px-3 py-1 bg-error-container text-on-error-container rounded-full text-[10px] font-bold">{{ $totalKurang }} Kurang</span>
            </div>
        </div>
    </form>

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
                    @forelse($produks as $i => $produk)
                    @php
                        $isKurang   = $produk->stok < $produk->stok_minimum;
                        $isBerlebih = $produk->stok > ($produk->stok_minimum * 3) && $produk->stok_minimum > 0;
                        $isAman     = !$isKurang && !$isBerlebih;
                    @endphp
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-6 py-4 text-sm text-slate-400 font-medium">{{ $produks->firstItem() + $i }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-slate-100 flex-shrink-0 overflow-hidden flex items-center justify-center text-xl">🌿</div>
                                <span class="font-bold text-on-surface">{{ $produk->nama }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm px-3 py-1 bg-slate-100 text-slate-600 rounded-lg font-medium">{{ $produk->kategori }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-slate-600">{{ $produk->satuan }}</td>
                        <td class="px-6 py-4 text-right font-bold {{ $isKurang ? 'text-error' : 'text-on-surface' }}">{{ number_format($produk->stok, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right text-sm text-slate-500">{{ number_format($produk->stok_minimum, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center">
                                @if($isKurang)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-error-container text-on-error-container rounded-full text-xs font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-error animate-pulse"></span> Kurang
                                </span>
                                @elseif($isBerlebih)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-tertiary-fixed text-on-tertiary-fixed rounded-full text-xs font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-tertiary animate-pulse"></span> Berlebih
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-primary-fixed text-on-primary-fixed rounded-full text-xs font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span> Aman
                                </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-1">
                                <!-- Edit Button -->
                                <button onclick="openEdit({{ $produk->id }}, '{{ addslashes($produk->nama) }}', '{{ $produk->kategori }}', '{{ $produk->satuan }}', {{ $produk->stok }}, {{ $produk->stok_minimum }})"
                                    class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-primary hover:bg-primary-container/10 transition-all">
                                    <span class="material-symbols-outlined text-[20px]">edit</span>
                                </button>
                                <!-- Delete Button -->
                                <form method="POST" action="{{ route('produk.destroy', $produk->id) }}"
                                    onsubmit="return confirm('Hapus produk {{ addslashes($produk->nama) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-error hover:bg-error-container/20 transition-all">
                                        <span class="material-symbols-outlined text-[20px]">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                            <span class="material-symbols-outlined text-4xl mb-2 block">inventory_2</span>
                            Belum ada data produk. Klik "Tambah Produk" untuk menambahkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        <div class="px-6 py-4 bg-slate-50/50 flex items-center justify-between border-t border-slate-100">
            <p class="text-xs font-medium text-slate-500">Menampilkan {{ $produks->firstItem() ?? 0 }}-{{ $produks->lastItem() ?? 0 }} dari {{ $produks->total() }} produk</p>
            <div class="flex items-center gap-1">
                {{ $produks->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Produk -->
<div id="modalTambah" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-8 w-full max-w-lg shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold font-headline">Tambah Produk Baru</h3>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form method="POST" action="{{ route('produk.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-on-surface-variant mb-1">Nama Produk</label>
                <input type="text" name="nama" required placeholder="Contoh: Bayam Hijau" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-1">Kategori</label>
                    <input type="text" name="kategori" required placeholder="Sayuran Daun" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-1">Satuan</label>
                    <input type="text" name="satuan" required placeholder="kg / ikat / pack" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-1">Stok Awal</label>
                    <input type="number" name="stok" required step="0.1" min="0" placeholder="0" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-1">Stok Minimum</label>
                    <input type="number" name="stok_minimum" required step="0.1" min="0" placeholder="0" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20">
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')"
                    class="flex-1 bg-slate-100 text-slate-600 py-3 rounded-full font-bold hover:bg-slate-200 transition-colors">Batal</button>
                <button type="submit"
                    class="flex-1 bg-gradient-to-br from-primary to-primary-container text-white py-3 rounded-full font-bold shadow-md hover:scale-[1.01] transition-transform">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Produk -->
<div id="modalEdit" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-8 w-full max-w-lg shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold font-headline">Edit Produk</h3>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form id="formEdit" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-on-surface-variant mb-1">Nama Produk</label>
                <input type="text" id="editNama" name="nama" required class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-1">Kategori</label>
                    <input type="text" id="editKategori" name="kategori" required class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-1">Satuan</label>
                    <input type="text" id="editSatuan" name="satuan" required class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-1">Stok Saat Ini</label>
                    <input type="number" id="editStok" name="stok" required step="0.1" min="0" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-on-surface-variant mb-1">Stok Minimum</label>
                    <input type="number" id="editStokMin" name="stok_minimum" required step="0.1" min="0" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20">
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')"
                    class="flex-1 bg-slate-100 text-slate-600 py-3 rounded-full font-bold hover:bg-slate-200 transition-colors">Batal</button>
                <button type="submit"
                    class="flex-1 bg-gradient-to-br from-primary to-primary-container text-white py-3 rounded-full font-bold shadow-md hover:scale-[1.01] transition-transform">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEdit(id, nama, kategori, satuan, stok, stokMin) {
    document.getElementById('editNama').value    = nama;
    document.getElementById('editKategori').value = kategori;
    document.getElementById('editSatuan').value  = satuan;
    document.getElementById('editStok').value    = stok;
    document.getElementById('editStokMin').value = stokMin;
    document.getElementById('formEdit').action   = '/produk/' + id;
    document.getElementById('modalEdit').classList.remove('hidden');
}
</script>
@endsection
