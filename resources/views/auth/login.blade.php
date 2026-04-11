<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - ROSO SAYUR</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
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
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .bg-login-image {
            background-image: url('{{ asset('images/greenhouse_bg.png') }}');
            background-size: cover;
            background-position: center;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
        }
    </style>
</head>
<body class="font-manrope antialiased bg-surface-container-lowest text-on-surface h-screen w-screen overflow-hidden flex selection:bg-primary selection:text-white relative">
    
    <div class="flex w-full h-full">
        <!-- Left Side: Image / Branding -->
        <div class="hidden lg:flex lg:w-7/12 relative bg-login-image group overflow-hidden">
            <!-- Overlay Gradient -->
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent mix-blend-multiply opacity-80 group-hover:opacity-70 transition-opacity duration-700"></div>
            
            <!-- Graphic Elements -->
            <div class="absolute top-12 left-12 flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-md border border-white/30 flex items-center justify-center text-white shadow-2xl">
                    <span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">eco</span>
                </div>
                <h1 class="text-3xl font-black font-headline tracking-tighter text-white drop-shadow-md">ROSO SAYUR</h1>
            </div>

            <!-- Content Bottom Left -->
            <div class="absolute bottom-16 left-16 max-w-2xl text-left transform translate-y-4 group-hover:translate-y-0 opacity-90 group-hover:opacity-100 transition-all duration-700">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/20 backdrop-blur-md border border-white/20 text-white text-xs font-bold uppercase tracking-widest mb-6">
                    <span class="w-2 h-2 rounded-full bg-primary-fixed shadow-[0_0_8px_#7ffc97] animate-pulse"></span>
                    Sistem Cerdas Greenhouse
                </div>
                <h2 class="text-5xl lg:text-6xl font-extrabold text-white leading-[1.1] tracking-tight mb-4 drop-shadow-lg">
                    Prediksi Cerdas,<br>Panen Maksimal.
                </h2>
                <p class="text-lg text-white/90 font-medium max-w-lg leading-relaxed drop-shadow-md">
                    Manajemen inventaris terintegrasi menggunakan AI metode Fuzzy Tsukamoto untuk mereduksi risiko kerugian secara presisi.
                </p>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full lg:w-5/12 flex items-center justify-center bg-surface-container-lowest relative">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-primary-container/20 rounded-full blur-[100px] pointer-events-none"></div>

            <div class="w-full max-w-md px-8 relative z-10">
                
                <div class="lg:hidden flex items-center gap-3 mb-10">
                    <div class="w-10 h-10 rounded-xl bg-primary-container flex items-center justify-center text-white shadow-lg">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">eco</span>
                    </div>
                    <h1 class="text-xl font-bold font-headline text-green-700 tracking-tight">ROSO SAYUR</h1>
                </div>

                <div class="space-y-2 mb-10">
                    <h3 class="text-4xl font-extrabold font-headline text-on-surface tracking-tight">Selamat Datang</h3>
                    <p class="text-on-surface-variant font-medium text-lg leading-relaxed">Masuk ke dasbor Anda untuk mengelola inventaris hari ini.</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address -->
                    <div class="space-y-2 group">
                        <label for="email" class="text-xs font-bold text-slate-500 uppercase tracking-widest ml-1 group-focus-within:text-primary transition-colors">Email Address</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary transition-colors">alternate_email</span>
                            <input id="email" class="block w-full bg-surface-container-low border border-transparent rounded-2xl py-4 pl-12 pr-4 text-sm font-medium focus:bg-white focus:border-primary/30 focus:ring-4 focus:ring-primary/10 outline-none transition-all placeholder:text-slate-400 @error('email') border-error/50 focus:border-error/50 focus:ring-error/10 @enderror" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="owner@rososayur.com" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-error font-semibold" />
                    </div>

                    <!-- Password -->
                    <div class="space-y-2 group">
                        <div class="flex items-center justify-between ml-1">
                            <label for="password" class="text-xs font-bold text-slate-500 uppercase tracking-widest group-focus-within:text-primary transition-colors">Password</label>
                            @if (Route::has('password.request'))
                                <a class="text-xs font-bold text-primary hover:text-primary-container transition-colors" href="{{ route('password.request') }}">
                                    Lupa sandi?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary transition-colors">lock</span>
                            <input id="password" class="block w-full bg-surface-container-low border border-transparent rounded-2xl py-4 pl-12 pr-4 text-sm font-medium focus:bg-white focus:border-primary/30 focus:ring-4 focus:ring-primary/10 outline-none transition-all placeholder:text-slate-400 @error('password') border-error/50 focus:border-error/50 focus:ring-error/10 @enderror"
                                            type="password"
                                            name="password"
                                            required autocomplete="current-password" placeholder="••••••••" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-error font-semibold" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                            <div class="relative flex items-center justify-center">
                                <input id="remember_me" type="checkbox" class="peer sr-only" name="remember">
                                <div class="w-5 h-5 rounded border-2 border-slate-300 peer-checked:bg-primary peer-checked:border-primary transition-all flex items-center justify-center group-hover:border-primary/50">
                                    <span class="material-symbols-outlined text-white text-[14px] opacity-0 peer-checked:opacity-100 transition-opacity">check</span>
                                </div>
                            </div>
                            <span class="ml-3 text-sm font-semibold text-slate-600 group-hover:text-slate-900 transition-colors">Ingat saya</span>
                        </label>
                    </div>

                    <div class="pt-6">
                        <button class="w-full bg-gradient-to-r from-primary to-primary-container text-white py-4 rounded-full font-bold text-sm shadow-[0_8px_24px_rgba(0,107,44,0.25)] hover:shadow-[0_12px_28px_rgba(0,107,44,0.35)] hover:-translate-y-0.5 transition-all active:scale-[0.98] flex items-center justify-center gap-2 group">
                            Masuk ke Dasbor
                            <span class="material-symbols-outlined group-hover:translate-x-1.5 transition-transform">arrow_forward</span>
                        </button>
                    </div>
                </form>

                <!-- User Helper Note -->
                <div class="mt-12 p-5 bg-surface-container-low rounded-2xl border border-outline-variant/30 flex gap-4 items-start">
                    <span class="material-symbols-outlined text-primary text-[20px] mt-0.5" style="font-variation-settings: 'FILL' 1;">info</span>
                    <div>
                        <p class="text-xs font-bold text-on-surface uppercase tracking-widest mb-1.5">Akses Akun Demo</p>
                        <p class="text-xs text-on-surface-variant font-medium leading-relaxed">
                            Owner: <span class="font-bold text-slate-800 bg-white px-2 py-0.5 rounded shadow-sm border border-slate-200">owner@rososayur.com</span>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
