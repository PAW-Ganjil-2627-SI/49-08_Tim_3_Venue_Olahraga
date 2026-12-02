<?php

namespace Database\Seeders;

use App\Models\Court;
use Illuminate\Database\Seeder;

class LapanganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Lapangan Futsal A', 'jenis_olahraga' => 'Futsal', 'harga_per_jam' => 150000, 'deskripsi' => 'Futsal indoor, lantai vinyl'],
            ['nama' => 'Lapangan Badminton 1', 'jenis_olahraga' => 'Badminton', 'harga_per_jam' => 60000, 'deskripsi' => 'Lapangan badminton indoor'],
            ['nama' => 'Lapangan Basket', 'jenis_olahraga' => 'Basket', 'harga_per_jam' => 100000, 'deskripsi' => 'Lapangan basket outdoor'],
        ];

        foreach ($data as $row) {
            Court::updateOrCreate(
                ['nama' => $row['nama']],
                $row + ['jam_buka' => '08:00:00', 'jam_tutup' => '22:00:00', 'status' => 'aktif']
            );
        }
    }
}