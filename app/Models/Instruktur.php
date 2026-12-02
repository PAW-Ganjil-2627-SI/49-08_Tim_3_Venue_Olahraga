<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instruktur extends Model
{
    protected $table = 'instruktur';

    protected $fillable = [
        'nama_instruktur',
        'nomor_lisensi',
        'cabang_olahraga',
        'mitra_venue',
        'no_hp',
        'status',
    ];
}
