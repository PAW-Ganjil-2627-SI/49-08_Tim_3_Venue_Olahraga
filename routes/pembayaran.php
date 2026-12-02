<?php

use Illuminate\Support\Facades\Route;

/*
| Modul Pembayaran & laporan. Nama route yang disepakati:
|   pembayaran.*          -> bayar atau upload bukti (user)
|   admin.pembayaran.*    -> verifikasi, ringkasan pendapatan (khusus admin)
*/

Route::middleware('auth')->group(function () {
    //
});