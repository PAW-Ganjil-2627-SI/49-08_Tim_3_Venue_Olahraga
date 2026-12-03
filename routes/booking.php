<?php

use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

/*
| Modul Booking. Nama route yang disepakati:
|   booking.index         -> riwayat booking milik user
|   booking.*             -> buat dan batalkan booking (user)
|   admin.booking.*       -> kelola booking (khusus admin)
*/

Route::middleware('auth')->group(function () {
    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('booking.show');
    Route::patch('/booking/{booking}/batal', [BookingController::class, 'batal'])->name('booking.batal');

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/booking', [AdminBookingController::class, 'index'])->name('booking.index');
            Route::patch('/booking/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('booking.status');
        });
});