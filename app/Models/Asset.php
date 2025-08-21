<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipe',
        'jenis_aset',
        'pic',
        'merk',
        'nomor_sn',
        'project',
        'lokasi',
        'tahun_beli',
        'harga_beli',
        'harga_sewa',
    ];
}
