<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatAlat extends Model
{
    protected $table = 'riwayat_alat';

    protected $fillable = [
        'alat_id',
        'tanggal',
        'jenis',
        'kondisi',
        'keterangan',
    ];

    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }
}
