<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PelangganSeeder::class,
            LapanganSeeder::class,
            BookingSeeder::class,
            PembayaranSeeder::class,
            InstrukturSeeder::class,
            AlatSeeder::class,
        ]);
    }
}