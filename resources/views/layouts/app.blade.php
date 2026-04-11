<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'ROSO SAYUR') }} - @yield('title', 'Dashboard')</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-primary-container": "#f7fff2",
                        "inverse-on-surface": "#eff1f3",
                        "on-secondary-fixed": "#002204",
                        "on-secondary-container": "#217128",
                        "on-background": "#191c1e",
                        "secondary-container": "#a0f399",
                        "on-tertiary-fixed-variant": "#8a143c",
                        "surface-tint": "#006e2d",
                        "surface-container": "#eceef0",
                        "outline": "#6e7b6c",
                        "on-surface": "#191c1e",
                        "on-tertiary": "#ffffff",
                        "tertiary-fixed-dim": "#ffb2bf",
                        "secondary-fixed-dim": "#88d982",
                        "surface-bright": "#f7f9fb",
                        "tertiary": "#a72d51",
                        "error-container": "#ffdad6",
                        "tertiary-fixed": "#ffd9de",
                        "on-secondary-fixed-variant": "#005312",
                        "surface-container-highest": "#e0e3e5",
                        "surface-container-low": "#f2f4f6",
                        "on-primary-fixed": "#002109",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed-variant": "#005320",
                        "inverse-primary": "#62df7d",
                        "on-surface-variant": "#3e4a3d",
                        "tertiary-container": "#c74668",
                        "primary-fixed": "#7ffc97",
                        "primary": "#006b2c",
                        "on-secondary": "#ffffff",
                        "error": "#ba1a1a",
                        "primary-container": "#00873a",
                        "surface-container-high": "#e6e8ea",
                        "surface": "#f7f9fb",
                        "on-error-container": "#93000a",
                        "on-tertiary-container": "#fffbff",
                        "surface-dim": "#d8dadc",
                        "surface-variant": "#e0e3e5",
                        "background": "#f7f9fb",
                        "on-tertiary-fixed": "#3f0016",
                        "outline-variant": "#bdcaba",
                        "inverse-surface": "#2d3133",
                        "secondary-fixed": "#a3f69c",
                        "on-error": "#ffffff",
                        "primary-fixed-dim": "#62df7d",
                        "on-primary": "#ffffff",
                        "secondary": "#1b6d24"
                    },
                    fontFamily: {
                        "headline": ["Manrope"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "2xl": "1rem", "3xl": "1.5rem", "full": "9999px"},
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .bg-glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--color-background, #f7f9fb);
        }
        h1, h2, h3, .font-headline {
            font-family: 'Manrope', sans-serif;
        }
    </style>
</head>
<body class="text-on-surface flex min-h-screen">
    <!-- SideNavBar -->
    <aside class="h-screen w-64 fixed left-0 top-0 border-r-0 bg-slate-50 shadow-[0_12px_40px_rgba(25,28,30,0.06)] flex flex-col h-full py-6 z-50">
        <div class="px-6 mb-10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary-container rounded-xl flex items-center justify-center text-white shadow-sm">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">eco</span>
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tighter text-green-700">ROSO SAYUR</h1>
                    <p class="text-[10px] font-bold tracking-[0.2em] text-green-600/60 uppercase">Digital Greenhouse</p>
                </div>
            </div>
        </div>
        <nav class="flex-1 space-y-1 px-2">
            @php $currentRoute = request()->route()->getName(); @endphp
            <!-- Beranda -->
            <a class="mx-2 rounded-xl transition-all flex items-center gap-3 px-4 py-3 active:scale-95 duration-150 {{ str_starts_with($currentRoute, 'dashboard') ? 'bg-green-600 text-white shadow-sm font-semibold' : 'text-slate-600 hover:bg-slate-200/50 hover:scale-[1.02] font-medium' }}" href="{{ route('dashboard') }}">
                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                <span class="font-manrope text-sm tracking-tight">Beranda</span>
            </a>
            <!-- Data Produk -->
            <a class="mx-2 rounded-xl transition-all flex items-center gap-3 px-4 py-3 active:scale-95 duration-150 {{ str_starts_with($currentRoute, 'produk') ? 'bg-green-600 text-white shadow-sm font-semibold' : 'text-slate-600 hover:bg-slate-200/50 hover:scale-[1.02] font-medium' }}" href="{{ route('produk.index') }}">
                <span class="material-symbols-outlined" data-icon="inventory_2" {{ str_starts_with($currentRoute, 'produk') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>inventory_2</span>
                <span class="font-manrope text-sm tracking-tight">Data Produk</span>
            </a>
            <!-- Riwayat Penjualan -->
            <a class="mx-2 rounded-xl transition-all flex items-center gap-3 px-4 py-3 active:scale-95 duration-150 {{ str_starts_with($currentRoute, 'penjualan') ? 'bg-green-600 text-white shadow-sm font-semibold' : 'text-slate-600 hover:bg-slate-200/50 hover:scale-[1.02] font-medium' }}" href="{{ route('penjualan.index') }}">
                <span class="material-symbols-outlined" data-icon="receipt_long">receipt_long</span>
                <span class="font-manrope text-sm tracking-tight">Riwayat Penjualan</span>
            </a>
            <!-- Input Permintaan -->
            <a class="mx-2 rounded-xl transition-all flex items-center gap-3 px-4 py-3 active:scale-95 duration-150 {{ str_starts_with($currentRoute, 'permintaan') ? 'bg-green-600 text-white shadow-sm font-semibold' : 'text-slate-600 hover:bg-slate-200/50 hover:scale-[1.02] font-medium' }}" href="{{ route('permintaan.index') }}">
                <span class="material-symbols-outlined" data-icon="add_shopping_cart">add_shopping_cart</span>
                <span class="font-manrope text-sm tracking-tight">Input Permintaan</span>
            </a>

            @if(Auth::user() && Auth::user()->role === 'owner')
            <!-- DIVIDER -->
            <div class="mx-6 my-4 border-t border-slate-200/70"></div>
            <!-- Prediksi Stok (Owner Only) -->
            <a class="mx-2 rounded-xl transition-all flex items-center gap-3 px-4 py-3 active:scale-95 duration-150 {{ str_starts_with($currentRoute, 'prediksi') ? 'bg-green-600 text-white shadow-sm font-semibold' : 'text-slate-600 hover:bg-slate-200/50 hover:scale-[1.02] font-medium' }}" href="{{ route('prediksi.index') }}">
                <span class="material-symbols-outlined" data-icon="online_prediction">online_prediction</span>
                <span class="font-manrope text-sm tracking-tight">Prediksi Stok</span>
            </a>
            <!-- Laporan (Owner Only) -->
            <a class="mx-2 rounded-xl transition-all flex items-center gap-3 px-4 py-3 active:scale-95 duration-150 {{ str_starts_with($currentRoute, 'laporan') ? 'bg-green-600 text-white shadow-sm font-semibold' : 'text-slate-600 hover:bg-slate-200/50 hover:scale-[1.02] font-medium' }}" href="{{ route('laporan.index') }}">
                <span class="material-symbols-outlined" data-icon="assessment" {{ str_starts_with($currentRoute, 'laporan') ? 'style="font-variation-settings: \'FILL\' 1;"' : '' }}>assessment</span>
                <span class="font-manrope text-sm tracking-tight">Laporan</span>
            </a>
            @endif
        </nav>
        <div class="px-4 mt-auto">
            <a class="text-slate-600 hover:bg-slate-200/50 mx-2 rounded-xl transition-all hover:scale-[1.02] flex items-center gap-3 px-4 py-3 active:scale-95 duration-150 mb-6" href="{{ route('profile.edit') }}">
                <span class="material-symbols-outlined" data-icon="settings">settings</span>
                <span class="font-manrope text-sm font-medium tracking-tight">Pengaturan</span>
            </a>
            <div class="bg-slate-100 rounded-2xl p-4 flex items-center gap-3">
                <img alt="User Profile" class="w-10 h-10 rounded-full object-cover" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=006b2c&color=fff"/>
                <div class="overflow-hidden">
                    <p class="text-xs font-bold text-on-surface truncate">{{ Auth::user()->name ?? 'Guest' }}</p>
                    <p class="text-[10px] text-on-surface-variant truncate uppercase tracking-widest">{{ Auth::user()->role ?? 'Admin' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2 text-center">
                @csrf
                <button type="submit" class="text-xs text-error font-semibold hover:underline">Logout</button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 ml-64 min-h-screen">
        <!-- TopNavBar -->
        <header class="sticky top-0 z-40 w-full bg-white/70 backdrop-blur-xl flex justify-between items-center h-16 px-8 ml-0">
            <div class="flex items-center gap-4 flex-1 max-w-xl">
                <div class="relative w-full group">
                    <span class="material-symbols-outlined text-slate-400 group-focus-within:text-green-600 transition-colors absolute left-3 top-1/2 -translate-y-1/2 text-sm">search</span>
                    <input class="w-full bg-surface-container-low border-none rounded-full py-2 pl-10 pr-4 text-sm focus:ring-2 focus:ring-green-500/20 placeholder:text-on-surface-variant/50" placeholder="Cari data produk atau laporan..." type="text"/>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <!-- Bell Button & Dropdown -->
                <div class="relative">
                    <button onclick="document.getElementById('notifDropdown').classList.toggle('hidden')" class="w-10 h-10 flex items-center justify-center text-slate-500 hover:bg-slate-100 rounded-full transition-colors relative">
                        <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
                        <span class="absolute top-2.5 right-2.5 w-2 h-2 bg-error rounded-full border-2 border-white"></span>
                    </button>

                    <!-- Notif Dropdown -->
                    <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-surface-container-lowest rounded-2xl shadow-[0_12px_40px_rgba(25,28,30,0.1)] border border-outline-variant/20 p-4 z-50">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-bold text-sm text-on-surface">Notifikasi Sistem</h4>
                            <span class="text-xs text-primary font-bold bg-primary-container/20 px-2 py-0.5 rounded">Baru</span>
                        </div>
                        <div class="space-y-3">
                            <div class="flex gap-3 items-start border-b border-surface-container-low pb-3">
                                <div class="w-8 h-8 rounded-full bg-error-container/50 flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-[16px] text-error">warning</span>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-on-surface">Stok Kritis!</p>
                                    <p class="text-[10px] text-on-surface-variant">Terdapat 3 produk dengan stok di bawah batas minimal penjualan harian.</p>
                                    <p class="text-[9px] text-slate-400 mt-1">Baru saja</p>
                                </div>
                            </div>
                            <div class="flex gap-3 items-start">
                                <div class="w-8 h-8 rounded-full bg-primary-container/20 flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-[16px] text-primary">online_prediction</span>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-on-surface">Prediksi Stok Selesai</p>
                                    <p class="text-[10px] text-on-surface-variant">Kalkulasi Fuzzy Tsukamoto untuk pesanan besok telah selesai diproses.</p>
                                    <p class="text-[9px] text-slate-400 mt-1">2 jam yang lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Help Button -->
                <button onclick="document.getElementById('helpModal').classList.remove('hidden')" class="w-10 h-10 flex items-center justify-center text-slate-500 hover:bg-slate-100 rounded-full transition-colors">
                    <span class="material-symbols-outlined" data-icon="help_outline">help_outline</span>
                </button>
                <div class="h-8 w-[1px] bg-outline-variant/30 mx-2"></div>
                <div class="flex items-center gap-3 pl-2">
                    <div class="text-right">
                        <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-wider">{{ now()->translatedFormat('l, d M') }}</p>
                        <p class="text-xs font-medium text-primary">Operasional Aktif</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Content -->
        @yield('content')
    </main>

    <!-- Help Modal -->
    <div id="helpModal" class="hidden fixed inset-0 z-[100] bg-black/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-surface-container-lowest rounded-3xl p-8 w-full max-w-lg shadow-[0_20px_60px_rgba(0,0,0,0.1)] border border-outline-variant/20 relative">
            <button onclick="document.getElementById('helpModal').classList.add('hidden')" class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center bg-surface-container-low hover:bg-slate-200 rounded-full text-slate-500 transition-colors">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
            
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 bg-primary-container/20 rounded-2xl flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-3xl">help</span>
                </div>
                <div>
                    <h3 class="text-xl font-bold font-headline text-on-surface">Panduan Cepat</h3>
                    <p class="text-xs font-medium text-on-surface-variant">Info singkat penggunaan ROSO SAYUR</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="bg-surface-container-low/50 p-4 rounded-2xl border border-outline-variant/10">
                    <p class="text-sm font-bold text-on-surface mb-1 flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-green-600">inventory_2</span> Menu Data Produk</p>
                    <p class="text-[11px] leading-relaxed text-on-surface-variant">Digunakan untuk melihat master data produk (sayur) dan mengecek status stok saat ini (Aman/Kurang/Berlebih).</p>
                </div>
                <div class="bg-surface-container-low/50 p-4 rounded-2xl border border-outline-variant/10">
                    <p class="text-sm font-bold text-on-surface mb-1 flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-blue-600">online_prediction</span> Menu Prediksi Stok</p>
                    <p class="text-[11px] leading-relaxed text-on-surface-variant">Menjalankan kalkulasi menggunakan algoritma Fuzzy Tsukamoto dari Telegram Bot untuk memberikan rekomendasi stok hari esok.</p>
                </div>
                <div class="bg-surface-container-low/50 p-4 rounded-2xl border border-outline-variant/10">
                    <p class="text-sm font-bold text-on-surface mb-1 flex items-center gap-2"><span class="material-symbols-outlined text-[16px] text-error">campaign</span> Input via Telegram</p>
                    <p class="text-[11px] leading-relaxed text-on-surface-variant">Bot Telegram secara langsung terintegrasi ke sistem untuk memproses order dan kalkulasi secara cepat.</p>
                </div>
            </div>

            <div class="mt-6 text-center">
                <button onclick="document.getElementById('helpModal').classList.add('hidden')" class="w-full bg-primary text-white py-3 rounded-full font-bold shadow-sm hover:scale-[1.02] active:scale-95 transition-all text-sm">
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    <!-- Script to close dropdowns when clicked outside -->
    <script>
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('notifDropdown');
            const bell = dropdown.previousElementSibling;
            if (!dropdown.contains(event.target) && !bell.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>
