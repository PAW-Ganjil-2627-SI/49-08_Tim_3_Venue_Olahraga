<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $fillable = [
        'nama_alat', 'kategori', 'kondisi', 'stok', 'tarif_sewa', 'keterangan',
    ];
}
