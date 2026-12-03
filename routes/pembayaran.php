<?php

use App\Http\Controllers\AdminPembayaranController;
use App\Http\Controllers\PembayaranController;
use Illuminate\Support\Facades\Route;

/*
| Modul Pembayaran & laporan. Nama route yang disepakati:
|   pembayaran.*          -> bayar atau upload bukti (user)
|   admin.pembayaran.*    -> verifikasi, ringkasan pendapatan (khusus admin)
*/

Route::middleware('auth')->group(function () {
    Route::get('/pembayaran/{booking}', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/pembayaran/{booking}', [PembayaranController::class, 'store'])->name('pembayaran.store');

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])->name('pembayaran.index');
            Route::patch('/pembayaran/{payment}/verifikasi', [AdminPembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
            Route::patch('/pembayaran/{payment}/tolak', [AdminPembayaranController::class, 'tolak'])->name('pembayaran.tolak');
        });
});