<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - ROSO SAYUR</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Outfit:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-manrope antialiased bg-surface-container-lowest text-on-surface h-screen w-screen overflow-hidden flex selection:bg-primary selection:text-white relative">
    
    <!-- Ornamental Background -->
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-primary-container/30 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-tertiary-container/20 rounded-full blur-[100px] pointer-events-none"></div>

    <!-- Main Container -->
    <div class="w-full h-full flex items-center justify-center p-6 relative z-10">
        
        <div class="w-full max-w-[1000px] bg-white rounded-[2rem] shadow-[0_20px_60px_rgba(25,28,30,0.06)] overflow-hidden flex flex-col md:flex-row min-h-[600px] border border-outline-variant/30 relative">
            
            <!-- Left Branding Side -->
            <div class="w-full md:w-5/12 bg-gradient-to-br from-primary to-primary-container p-10 flex flex-col justify-between relative overflow-hidden text-white">
                <!-- Overlay pattern -->
                <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-12">
                        <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/30 text-2xl shadow-lg">
                            🍅
                        </div>
                        <h1 class="text-2xl font-black font-headline tracking-tight">ROSO SAYUR</h1>
                    </div>
                </div>

                <div class="relative z-10 space-y-4 max-w-sm mt-auto">
                    <h2 class="text-4xl font-extrabold font-headline leading-tight tracking-tight">
                        Prediksi Cerdas,<br>Panen Maksimal.
                    </h2>
                    <p class="text-primary-container-light text-sm font-medium leading-relaxed opacity-90">
                        Manajemen inventaris hasil panen greenhouse terintegrasi menggunakan AI metode Fuzzy Tsukamoto.
                    </p>
                </div>
            </div>

            <!-- Right Login Form Side -->
            <div class="w-full md:w-7/12 p-8 md:p-14 flex flex-col justify-center bg-surface-container-lowest">
                
                <div class="max-w-md w-full mx-auto space-y-8">
                    
                    <div class="space-y-2">
                        <h3 class="text-3xl font-extrabold font-headline text-on-surface tracking-tight">Selamat Datang</h3>
                        <p class="text-on-surface-variant font-medium">Masuk untuk mengelola stok dan melihat prediksi penjualan hari ini.</p>
                    </div>

                    <!-- Session Status -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <!-- Email Address -->
                        <div class="space-y-2 group">
                            <label for="email" class="text-xs font-bold text-slate-500 uppercase tracking-wider ml-1 group-focus-within:text-primary transition-colors">Email Address</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary transition-colors">alternate_email</span>
                                <input id="email" class="block w-full bg-surface-container-low border-none rounded-xl py-3.5 pl-12 pr-4 text-sm font-medium focus:ring-2 focus:ring-primary/20 outline-none transition-all placeholder:text-slate-400 @error('email') ring-2 ring-error/50 @enderror" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="owner@rososayur.com" />
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-error font-semibold" />
                        </div>

                        <!-- Password -->
                        <div class="space-y-2 group">
                            <div class="flex items-center justify-between ml-1">
                                <label for="password" class="text-xs font-bold text-slate-500 uppercase tracking-wider group-focus-within:text-primary transition-colors">Password</label>
                                @if (Route::has('password.request'))
                                    <a class="text-xs font-bold text-primary hover:text-primary-container transition-colors" href="{{ route('password.request') }}">
                                        Lupa sandi?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary transition-colors">lock</span>
                                <input id="password" class="block w-full bg-surface-container-low border-none rounded-xl py-3.5 pl-12 pr-4 text-sm font-medium focus:ring-2 focus:ring-primary/20 outline-none transition-all placeholder:text-slate-400 @error('password') ring-2 ring-error/50 @enderror"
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

                        <div class="pt-4">
                            <button class="w-full bg-gradient-to-br from-primary to-primary-container text-white py-4 rounded-xl font-bold text-sm shadow-[0_8px_20px_rgba(0,107,44,0.2)] hover:scale-[1.01] transition-transform active:scale-95 flex items-center justify-center gap-2 group">
                                Masuk ke Dashboard
                                <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            </button>
                        </div>
                    </form>

                    <!-- User Helper Note -->
                    <div class="mt-8 p-4 bg-primary-container/10 rounded-xl border border-primary/20 flex gap-3 items-start">
                        <span class="material-symbols-outlined text-primary text-[20px] mt-0.5">info</span>
                        <div>
                            <p class="text-xs font-semibold text-on-surface">Akun Demo (Role Validation)</p>
                            <p class="text-xs text-on-surface-variant mt-1">Gunakan <span class="font-bold">owner@rososayur.com</span> untuk akses penuh termasuk export laporan, atau <span class="font-bold">admin@rososayur.com</span> (Password: password).</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>
