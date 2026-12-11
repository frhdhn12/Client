<?php

use App\Http\Controllers\Client\CsoController;
use App\Http\Controllers\Client\DisplayController;
use App\Http\Controllers\Client\PengaduanController;
use Illuminate\Support\Facades\Route;

// 1. Layar Kiosk Antrian Client (Pilih Layanan: Pembayaran / CSO)
Route::get('/', [PengaduanController::class, 'index'])->name('client.pengaduan.index');
Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('client.pengaduan.store');
Route::get('/cek-status', [PengaduanController::class, 'cekStatus'])->name('client.pengaduan.status');

// 2. Panel Operator CSO (Client)
Route::prefix('cso')->name('client.cso.')->group(function () {
    Route::get('/', [CsoController::class, 'index'])->name('index');
    Route::post('/aksi', [CsoController::class, 'aksi'])->name('aksi');
    Route::post('/update-tiket', [CsoController::class, 'updateTiket'])->name('updateTiket');
});

// 3. Display Antrian TV Ruang Tunggu
Route::get('/display', [DisplayController::class, 'index'])->name('client.display.index');
Route::get('/display/feed', [DisplayController::class, 'feed'])->name('client.display.feed');