<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    // Nama tabel (karena pakai 'siswas')
    protected $table = 'siswas';

    protected $fillable = [
        'nis',
        'nama',
        'kelas_id',  // REVISI: ganti dari 'kelas' jadi 'kelas_id'
        'user_id',
    ];

    /**
     * RELASI KE TABEL KELAS (MASTER KELAS)
     * REVISI: Tambahkan relasi ini
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * RELASI KE TABEL USER (AKUN LOGIN)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}