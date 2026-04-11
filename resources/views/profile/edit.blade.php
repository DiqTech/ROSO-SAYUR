@extends('layouts.app')

@section('title', 'Pengaturan Profil')

@section('content')
<div class="p-8 max-w-7xl mx-auto space-y-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h2 class="text-4xl font-extrabold tracking-tight text-on-surface font-headline mb-2">Pengaturan Profil</h2>
            <p class="text-on-surface-variant text-lg">Sesuaikan informasi dasar dan keamanan akun akses ROSO SAYUR Anda.</p>
        </div>
    </div>

    <!-- Flash Message -->
    @if(session('status') === 'profile-updated')
    <div class="bg-primary-fixed/30 border border-primary/20 text-primary px-6 py-4 rounded-2xl flex items-center gap-3">
        <span class="material-symbols-outlined">check_circle</span>
        Profil berhasil diperbarui.
    </div>
    @endif
    @if(session('status') === 'password-updated')
    <div class="bg-primary-fixed/30 border border-primary/20 text-primary px-6 py-4 rounded-2xl flex items-center gap-3">
        <span class="material-symbols-outlined">check_circle</span>
        Password berhasil diperbarui.
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Update Profile Information -->
        <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-[0_12px_40px_rgba(25,28,30,0.04)] border border-outline-variant/10">
            <h3 class="text-xl font-bold font-headline text-on-surface mb-2">Informasi Profil</h3>
            <p class="text-xs text-on-surface-variant mb-6">Perbarui nama dan alamat email akun Anda.</p>
            
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                @csrf
                @method('patch')

                <div>
                    <label for="name" class="block text-sm font-semibold text-on-surface-variant mb-1">Nama Lengkap</label>
                    <input id="name" name="name" type="text" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                    @if($errors->has('name'))
                    <p class="text-sm text-error mt-1">{{ $errors->first('name') }}</p>
                    @endif
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-on-surface-variant mb-1">Email</label>
                    <input id="email" name="email" type="email" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20" value="{{ old('email', $user->email) }}" required autocomplete="username" />
                    @if($errors->has('email'))
                    <p class="text-sm text-error mt-1">{{ $errors->first('email') }}</p>
                    @endif
                </div>

                <div class="pt-2">
                    <button type="submit" class="bg-gradient-to-br from-primary to-primary-container text-white px-6 py-2.5 rounded-full font-bold shadow-sm hover:scale-[1.02] active:scale-95 transition-all">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Update Password -->
        <div class="bg-surface-container-lowest rounded-3xl p-8 shadow-[0_12px_40px_rgba(25,28,30,0.04)] border border-outline-variant/10">
            <h3 class="text-xl font-bold font-headline text-on-surface mb-2">Ubah Password</h3>
            <p class="text-xs text-on-surface-variant mb-6">Pastikan akun Anda menggunakan password yang panjang dan acak untuk tetap aman.</p>
            
            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                @method('put')

                <div>
                    <label for="update_password_current_password" class="block text-sm font-semibold text-on-surface-variant mb-1">Password Saat Ini</label>
                    <input id="update_password_current_password" name="current_password" type="password" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20" autocomplete="current-password" />
                    @if($errors->updatePassword->has('current_password'))
                    <p class="text-sm text-error mt-1">{{ $errors->updatePassword->first('current_password') }}</p>
                    @endif
                </div>

                <div>
                    <label for="update_password_password" class="block text-sm font-semibold text-on-surface-variant mb-1">Password Baru</label>
                    <input id="update_password_password" name="password" type="password" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20" autocomplete="new-password" />
                    @if($errors->updatePassword->has('password'))
                    <p class="text-sm text-error mt-1">{{ $errors->updatePassword->first('password') }}</p>
                    @endif
                </div>

                <div>
                    <label for="update_password_password_confirmation" class="block text-sm font-semibold text-on-surface-variant mb-1">Konfirmasi Password Baru</label>
                    <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-primary/20" autocomplete="new-password" />
                    @if($errors->updatePassword->has('password_confirmation'))
                    <p class="text-sm text-error mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                    @endif
                </div>

                <div class="pt-2">
                    <button type="submit" class="bg-slate-800 text-white px-6 py-2.5 rounded-full font-bold shadow-sm hover:bg-slate-700 transition-colors">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </div>

        <!-- Delete Account (Full Width) -->
        <div class="md:col-span-2 bg-error-container/30 rounded-3xl p-8 shadow-[0_12px_40px_rgba(25,28,30,0.04)] border border-error/20">
            <h3 class="text-xl font-bold font-headline text-error mb-2">Hapus Akun</h3>
            <p class="text-sm text-on-surface-variant mb-6 max-w-2xl">Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen. Sebelum menghapus akun Anda, harap unduh data atau informasi apa pun yang ingin Anda simpan.</p>
            
            <button onclick="document.getElementById('confirmUserDeletion').classList.remove('hidden')" class="bg-error text-white px-6 py-2.5 rounded-full font-bold shadow-sm hover:scale-[1.02] active:scale-95 transition-all">
                Hapus Akun Secara Permanen
            </button>
        </div>
    </div>
</div>

<!-- Modal Delete Account -->
<div id="confirmUserDeletion" class="{{ $errors->userDeletion->isNotEmpty() ? '' : 'hidden' }} fixed inset-0 z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-8 w-full max-w-lg shadow-2xl">
        <h3 class="text-xl font-bold font-headline text-on-surface mb-2">Apakah Anda yakin ingin menghapus akun?</h3>
        <p class="text-sm text-on-surface-variant mb-6">Sekali dihapus, semua data profil Anda akan hilang selamanya. Masukkan password Anda untuk konfirmasi.</p>
        
        <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
            @csrf
            @method('delete')

            <div>
                <label for="password" class="sr-only">Password</label>
                <input id="password" name="password" type="password" class="w-full bg-surface-container-low border-none rounded-xl px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-error/20" placeholder="Password Saat Ini" autofocus />
                @if($errors->userDeletion->has('password'))
                <p class="text-sm text-error mt-1">{{ $errors->userDeletion->first('password') }}</p>
                @endif
            </div>

            <div class="flex gap-3 pt-4">
                <button type="button" onclick="document.getElementById('confirmUserDeletion').classList.add('hidden')" class="flex-1 bg-slate-100 text-slate-600 py-3 rounded-full font-bold hover:bg-slate-200 transition-colors">
                    Batal
                </button>
                <button type="submit" class="flex-1 bg-error text-white py-3 rounded-full font-bold shadow-sm hover:bg-red-700 transition-colors">
                    Hapus Akun
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
