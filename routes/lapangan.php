<?php

use Illuminate\Support\Facades\Route;

/*
| Modul Lapangan. Nama route yang disepakati:
|   lapangan.index        -> daftar lapangan untuk user
|   admin.lapangan.*      -> CRUD lapangan (khusus admin)
*/

Route::middleware('auth')->group(function () {
    //
});