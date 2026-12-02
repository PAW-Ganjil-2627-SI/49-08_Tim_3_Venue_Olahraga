<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    public const STATUS = ['aktif', 'nonaktif'];
    public const PERMUKAAN = ['Rumput Sintetis', 'Rumput Alami', 'Vinyl', 'Parket', 'Semen', 'Karpet'];
    public const STATUS_FISIK = ['Baik', 'Perlu Perbaikan', 'Rusak', 'Dalam Perawatan'];

    protected $table = 'courts';

    protected $fillable = [
        'nama', 'jenis_olahraga', 'jenis_permukaan', 'panjang', 'lebar',
        'harga_per_jam', 'deskripsi', 'jam_buka', 'jam_tutup', 'status', 'status_fisik',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'court_id');
    }
}