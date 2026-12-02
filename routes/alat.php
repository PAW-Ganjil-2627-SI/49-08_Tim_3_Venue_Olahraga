<?php

use App\Http\Controllers\AlatController;
use Illuminate\Support\Facades\Route;

/*
| Modul Rental Alat. Nama route:
|   admin.alat.*          -> CRUD alat (khusus admin)
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('alat', AlatController::class);
    });