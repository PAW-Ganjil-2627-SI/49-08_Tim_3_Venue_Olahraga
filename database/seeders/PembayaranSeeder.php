<?php

namespace Database\Seeders;

use App\Models\Booking;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        // Setiap booking yang belum punya tagihan dibuatkan data pembayaran
        Booking::doesntHave('payment')->get()->each(function (Booking $booking) {
            $booking->payment()->create([
                'jumlah' => $booking->total_harga,
                'status' => $booking->status === 'confirmed' ? 'lunas' : 'belum_bayar',
            ]);
        });
    }
}