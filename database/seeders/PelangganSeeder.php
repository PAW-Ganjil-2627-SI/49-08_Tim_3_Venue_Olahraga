<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        Pelanggan::updateOrCreate(
            ['email' => 'admin@venue.test'],
            [
                'nama' => 'Administrator',
                'password' => 'admin12345',
                'no_telepon' => '081234567890',
                'alamat' => 'Telkom University, Bandung',
                'level_member' => 'VIP',
                'role' => 'admin',
            ]
        );

        Pelanggan::updateOrCreate(
            ['email' => 'user@venue.test'],
            [
                'nama' => 'Pelanggan Demo',
                'password' => 'user12345',
                'no_telepon' => '085678901234',
                'alamat' => 'Jl. Telekomunikasi No. 1, Bandung',
                'level_member' => 'Basic',
                'role' => 'user',
            ]
        );
    }
}