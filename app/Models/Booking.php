<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    public const STATUS = ['pending', 'confirmed', 'batal'];

    protected $table = 'bookings';

    protected $fillable = [
        'pelanggan_id', 'court_id', 'tanggal', 'jam_mulai',
        'jam_selesai', 'total_harga', 'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function court()
    {
        return $this->belongsTo(Court::class, 'court_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'booking_id');
    }
}