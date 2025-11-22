<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Laporan extends Model
{
    use HasFactory;

    // Nama tabel (opsional kalau nama tabel jamak)
    protected $table = 'laporan';

    // Kolom yang boleh di–mass assign
    protected $fillable = [
        'nama_lengkap',
        'email',
        'telepon',
        'kategori',
        'judul',
        'deskripsi',
        'lokasi',
        'bukti',
        'status',
    ];
}
