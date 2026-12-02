<?php

namespace Database\Seeders;

use App\Models\Alat;
use Illuminate\Database\Seeder;

class AlatSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_alat' => 'Raket Badminton Yonex', 'kategori' => 'Raket', 'kondisi' => 'Baik', 'stok' => 10, 'tarif_sewa' => 15000, 'keterangan' => null],
            ['nama_alat' => 'Bola Futsal Molten', 'kategori' => 'Bola', 'kondisi' => 'Baik', 'stok' => 5, 'tarif_sewa' => 20000, 'keterangan' => null],
            ['nama_alat' => 'Rompi Latihan Orange', 'kategori' => 'Rompi', 'kondisi' => 'Rusak Ringan', 'stok' => 12, 'tarif_sewa' => 5000, 'keterangan' => 'Jahitan lepas sedikit'],
        ];

        foreach ($data as $row) {
            Alat::updateOrCreate(['nama_alat' => $row['nama_alat']], $row);
        }
    }
}