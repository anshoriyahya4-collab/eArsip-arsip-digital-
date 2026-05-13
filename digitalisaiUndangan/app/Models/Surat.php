<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    protected $fillable = [
        'judul_surat',
        'nomor_surat',
        'tanggal_surat',
        'kategori_surat',
        'pengirim',
        'penerima',
        'keterangan',
        'file_surat',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
    ];
}
