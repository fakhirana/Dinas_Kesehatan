<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatKesehatan extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'kesehatan';

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'nik',
        'nama',
        'riwayat_penyakit',
        'faskes',
        'tahun',
    ];

    // Jika kolom created_at & updated_at tidak digunakan, bisa nonaktifkan timestamps
    public $timestamps = false;
}
