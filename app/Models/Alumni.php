<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'daftar_alumni';

    protected $fillable = [
        'user_id',
        'nis',
        'nama_siswa',
        'nama_orang_tua',
        'tempat_tanggal_lahir',
        'sttp_nomor_tahun',
        'sekolah_asal',
        'pekerjaan_kuliah',
    ];
}

