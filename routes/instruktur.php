<?php

use App\Http\Controllers\InstrukturController;
use Illuminate\Support\Facades\Route;

/*
| Modul Instruktur & Coach. Nama route:
|   admin.instruktur.*    -> CRUD instruktur (khusus admin)
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('instruktur', InstrukturController::class)->except(['show']);
    });