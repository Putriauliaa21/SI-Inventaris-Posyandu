<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';

    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'kategori_alat_id',
        'kondisi',
        'jumlah',
        'lokasi',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriAlat::class, 'kategori_alat_id');
    }

    public function riwayat()
    {
        return $this->hasMany(RiwayatAlat::class);
    }
}
