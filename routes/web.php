<?php

use App\Http\Controllers\Admin\HariLiburController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\WajibPajakController;
use App\Http\Controllers\Admin\NotifikasiLogController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\Admin\WaTemplateController;
use App\Http\Controllers\KonfirmasiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::post('/admin/masa-pajak/generate', [DashboardController::class, 'generateMasaPajak'])->name('admin.masa-pajak.generate');
    Route::post('/admin/notifikasi/kirim-demo', [DashboardController::class, 'kirimNotifikasiDemo'])->name('admin.notifikasi.kirim-demo');
    Route::get('/admin/bukti/{bukti}/file', [VerifikasiController::class, 'lihatFile'])->name('admin.bukti.file');
    Route::post('/admin/bukti/{bukti}/verifikasi', [VerifikasiController::class, 'verifikasi'])->name('admin.bukti.verifikasi');
    Route::get('/admin/wa-template', [WaTemplateController::class, 'index'])->name('admin.wa-template.index');
    Route::put('/admin/wa-template/{waTemplate}', [WaTemplateController::class, 'update'])->name('admin.wa-template.update');
    Route::post('/admin/wa-template/{waTemplate}/reset', [WaTemplateController::class, 'reset'])->name('admin.wa-template.reset');
    Route::resource('admin/wajib-pajak', WajibPajakController::class)->names('admin.wajib-pajak')->except('show');
    Route::get('/admin/hari-libur', [HariLiburController::class, 'index'])->name('admin.hari-libur.index');
    Route::post('/admin/hari-libur', [HariLiburController::class, 'store'])->name('admin.hari-libur.store');
    Route::delete('/admin/hari-libur/{hariLibur}', [HariLiburController::class, 'destroy'])->name('admin.hari-libur.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/konfirmasi/{token}', [KonfirmasiController::class, 'show'])->name('konfirmasi.show');
Route::post('/konfirmasi/{token}', [KonfirmasiController::class, 'store'])->name('konfirmasi.store');

require __DIR__.'/auth.php';
