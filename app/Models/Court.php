<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    public const STATUS = ['aktif', 'nonaktif'];

    protected $table = 'courts';

    protected $fillable = [
        'nama', 'jenis_olahraga', 'harga_per_jam', 'deskripsi',
        'jam_buka', 'jam_tutup', 'status',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'court_id');
    }
}