<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TelegramWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/webhook/telegram', [TelegramWebhookController::class, 'handle']);

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PermintaanController;
use App\Http\Controllers\PrediksiController;
use App\Http\Controllers\LaporanController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('produk', ProdukController::class);
    
    Route::resource('penjualan', PenjualanController::class);
    
    Route::resource('permintaan', PermintaanController::class);
    Route::post('permintaan/reminder', [PermintaanController::class, 'sendReminder'])->name('permintaan.reminder');

    Route::get('/permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');

    Route::middleware(['role:owner'])->group(function () {
        Route::get('/prediksi', [PrediksiController::class, 'index'])->name('prediksi.index');
        Route::post('/prediksi/proses', [PrediksiController::class, 'proses'])->name('prediksi.proses');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    });

    // Excel export bisa diakses semua user authenticated (untuk tombol di penjualan juga)
    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
