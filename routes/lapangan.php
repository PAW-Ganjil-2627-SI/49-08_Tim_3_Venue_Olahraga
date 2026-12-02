
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourtController;

// Halaman lapangan untuk user
Route::get('/lapangan', [CourtController::class, 'index'])
    ->name('lapangan.index');

// Khusus admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware('role:admin')
    ->group(function () {

        Route::get('/lapangan', [CourtController::class, 'adminIndex'])
            ->name('lapangan.index');

        Route::get('/lapangan/create', [CourtController::class, 'create'])
            ->name('lapangan.create');

        Route::post('/lapangan', [CourtController::class, 'store'])
            ->name('lapangan.store');

        Route::get('/lapangan/{court}/edit', [CourtController::class, 'edit'])
            ->name('lapangan.edit');

        Route::put('/lapangan/{court}', [CourtController::class, 'update'])
            ->name('lapangan.update');

        Route::delete('/lapangan/{court}', [CourtController::class, 'destroy'])
            ->name('lapangan.destroy');
    });
