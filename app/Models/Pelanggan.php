<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pelanggan extends Authenticatable
{
    public const LEVELS = ['Basic', 'Gold', 'VIP'];
    public const ROLES = ['admin', 'user'];

    protected $table = 'pelanggan';

    protected $fillable = [
        'nama', 'email', 'password', 'no_telepon', 'alamat', 'level_member', 'role',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function getRememberTokenName()
    {
        return '';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function levelBadgeClass(): string
    {
        return match ($this->level_member) {
            'VIP' => 'bg-danger',
            'Gold' => 'bg-warning text-dark',
            default => 'bg-secondary',
        };
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'pelanggan_id');
    }
}