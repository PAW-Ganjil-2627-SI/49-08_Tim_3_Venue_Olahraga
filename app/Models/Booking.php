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

    public function alats()
    {
        return $this->belongsToMany(Alat::class, 'booking_alat')
            ->withPivot('jumlah', 'harga_satuan', 'subtotal')
            ->withTimestamps();
    }

    // Booking yang masih aktif (bukan batal) dan jamnya bertabrakan dengan rentang ini
    public function scopeAktifPadaJam($query, string $tanggal, string $mulai, string $selesai)
    {
        return $query->whereDate('tanggal', $tanggal)
            ->where('status', '!=', 'batal')
            ->where('jam_mulai', '<', $selesai)
            ->where('jam_selesai', '>', $mulai);
    }

    // Sama seperti di atas, tapi khusus satu lapangan (dipakai untuk cek jam bentrok)
    public function scopeBentrok($query, int $courtId, string $tanggal, string $mulai, string $selesai)
    {
        return $query->where('court_id', $courtId)->aktifPadaJam($tanggal, $mulai, $selesai);
    }

    public function durasiJam(): int
    {
        return intdiv(strtotime($this->jam_selesai) - strtotime($this->jam_mulai), 3600);
    }

    public function jamLabel(): string
    {
        return substr($this->jam_mulai, 0, 5) . ' - ' . substr($this->jam_selesai, 0, 5);
    }

    public function bisaDibatalkan(): bool
    {
        return $this->status === 'pending' && $this->payment?->status !== 'lunas';
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'confirmed' => 'bg-success',
            'batal' => 'bg-secondary',
            default => 'bg-warning text-dark',
        };
    }
}