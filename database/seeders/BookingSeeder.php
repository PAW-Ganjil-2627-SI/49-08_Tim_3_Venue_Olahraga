<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\Booking;
use App\Models\Court;
use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $user = Pelanggan::where('email', 'user@venue.test')->first();
        $futsal = Court::where('nama', 'Lapangan Futsal A')->first();
        $badminton = Court::where('nama', 'Lapangan Badminton 1')->first();
        $raket = Alat::where('nama_alat', 'Raket Badminton Yonex')->first();

        if (! $user || ! $futsal || ! $badminton) {
            return;
        }

        $contoh = [
            // sudah lewat & selesai
            ['court' => $futsal, 'tanggal' => today()->subDays(2), 'mulai' => '19:00', 'durasi' => 2, 'status' => 'confirmed', 'alat' => []],
            // besok, belum dibayar, ikut sewa 2 raket
            ['court' => $badminton, 'tanggal' => today()->addDay(), 'mulai' => '16:00', 'durasi' => 1, 'status' => 'pending',
                'alat' => $raket ? [$raket->id => 2] : []],
            // lusa, belum dibayar
            ['court' => $futsal, 'tanggal' => today()->addDays(2), 'mulai' => '20:00', 'durasi' => 1, 'status' => 'pending', 'alat' => []],
        ];

        foreach ($contoh as $c) {
            $mulai = $c['mulai'] . ':00';
            $selesai = sprintf('%02d:00:00', (int) substr($c['mulai'], 0, 2) + $c['durasi']);

            $alatPivot = [];
            foreach ($c['alat'] as $alatId => $jumlah) {
                $alat = Alat::find($alatId);
                $alatPivot[$alatId] = [
                    'jumlah' => $jumlah,
                    'harga_satuan' => (int) $alat->tarif_sewa,
                    'subtotal' => $jumlah * (int) $alat->tarif_sewa,
                ];
            }

            $total = $c['durasi'] * $c['court']->harga_per_jam + array_sum(array_column($alatPivot, 'subtotal'));

            // Cari booking yang sama supaya seeder aman dijalankan berulang
            $booking = Booking::where('pelanggan_id', $user->id)
                ->where('court_id', $c['court']->id)
                ->whereDate('tanggal', $c['tanggal'])
                ->where('jam_mulai', $mulai)
                ->first() ?? new Booking();

            $booking->fill([
                'pelanggan_id' => $user->id,
                'court_id' => $c['court']->id,
                'tanggal' => $c['tanggal']->toDateString(),
                'jam_mulai' => $mulai,
                'jam_selesai' => $selesai,
                'total_harga' => $total,
                'status' => $c['status'],
            ])->save();

            $booking->alats()->sync($alatPivot);
        }
    }
}