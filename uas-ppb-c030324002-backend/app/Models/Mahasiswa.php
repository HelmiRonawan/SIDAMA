<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas';

    protected $fillable = [
        'nim',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'jurusan',
        'tahun_masuk',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tahun_masuk'   => 'integer',
    ];
}
