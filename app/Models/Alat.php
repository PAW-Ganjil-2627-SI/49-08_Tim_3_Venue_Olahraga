<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Alat extends Model
{
    protected $fillable = [
        'nama_alat', 'kategori', 'kondisi', 'stok', 'tarif_sewa', 'keterangan',
    ];

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_alat')
            ->withPivot('jumlah', 'harga_satuan', 'subtotal')
            ->withTimestamps();
    }

    // Stok yang masih bisa disewa pada tanggal & jam tertentu
    public function sisaStok(string $tanggal, string $mulai, string $selesai): int
    {
        $dipakai = DB::table('booking_alat')
            ->join('bookings', 'bookings.id', '=', 'booking_alat.booking_id')
            ->where('booking_alat.alat_id', $this->id)
            ->whereDate('bookings.tanggal', $tanggal)
            ->where('bookings.status', '!=', 'batal')
            ->where('bookings.jam_mulai', '<', $selesai)
            ->where('bookings.jam_selesai', '>', $mulai)
            ->sum('booking_alat.jumlah');

        return max(0, $this->stok - (int) $dipakai);
    }
}