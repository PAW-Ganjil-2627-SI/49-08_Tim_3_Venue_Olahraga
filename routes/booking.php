<?php

use Illuminate\Support\Facades\Route;

/*
| Modul Booking. Nama route yang disepakati:
|   booking.index         -> riwayat booking milik user
|   booking.*             -> buat dan batalkan booking (user)
|   admin.booking.*       -> kelola booking (khusus admin)
*/

Route::middleware('auth')->group(function () {
    //
});