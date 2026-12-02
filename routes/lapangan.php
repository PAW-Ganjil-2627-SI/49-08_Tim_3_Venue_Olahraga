<?php

use App\Http\Controllers\CourtController;
use Illuminate\Support\Facades\Route;

/*
| Modul Lapangan. Nama route yang disepakati:
|   lapangan.index        -> daftar lapangan untuk user
|   admin.lapangan.*      -> CRUD lapangan (khusus admin)
*/

Route::middleware('auth')->group(function () {
    Route::get('/lapangan', [CourtController::class, 'daftar'])->name('lapangan.index');

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('lapangan', CourtController::class)
                ->except(['show'])
                ->parameters(['lapangan' => 'court']);
        });
});