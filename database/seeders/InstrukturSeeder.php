<?php

namespace Database\Seeders;

use App\Models\Instruktur;
use Illuminate\Database\Seeder;

class InstrukturSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Budi Santoso',   'LIC-BDM-001', 'Badminton', 'GOR Sentosa',   '081234567890', 'Aktif'],
            ['Rina Wulandari', 'LIC-TNS-002', 'Tenis',     'Arena Prima',   '082111222333', 'Aktif'],
            ['Andi Pratama',   'LIC-FUT-003', 'Futsal',    'Futsal Center', '085777888999', 'Nonaktif'],
        ];

        foreach ($data as [$nama, $lisensi, $cabang, $venue, $hp, $status]) {
            Instruktur::updateOrCreate(
                ['nomor_lisensi' => $lisensi],
                [
                    'nama_instruktur' => $nama,
                    'cabang_olahraga' => $cabang,
                    'mitra_venue'     => $venue,
                    'no_hp'           => $hp,
                    'status'          => $status,
                ]
            );
        }
    }
}
