<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bayi extends Model
{
    protected $fillable = [
        'nama_bayi',
        'nik',
        'nama_ibu',
        'tanggal_lahir',
        'jenis_kelamin',
        'panjang_badan',
        'berat_badan'
    ];
}