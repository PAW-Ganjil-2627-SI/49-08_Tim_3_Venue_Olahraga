<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public const STATUS = ['belum_bayar', 'menunggu_verifikasi', 'lunas'];

    protected $table = 'payments';

    protected $fillable = ['booking_id', 'jumlah', 'status', 'bukti'];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}