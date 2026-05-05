<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ulangan extends Model
{
    use HasFactory;

    /**
     * =========================
     * MASS ASSIGNMENT
     * =========================
     */
    protected $fillable = [
        'mapel_id',
        'judul',
        'jenis',   // pg | uraian | campuran
        'durasi',  // menit
    ];

    /**
     * =========================
     * RELATIONSHIP
     * =========================
     */

    /**
     * Ulangan milik satu Mapel
     */
    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    /**
     * Ulangan punya banyak Soal
     */
    public function soal()
    {
        return $this->hasMany(Soal::class, 'ulangan_id');
    }

    /**
     * Ulangan punya banyak hasil siswa
     * (untuk nilai & riwayat)
     */
    public function hasil()
    {
        return $this->hasMany(HasilUlangan::class, 'ulangan_id');
    }

    /**
     * =========================
     * HELPER METHOD
     * =========================
     */

    /**
     * Apakah ulangan pilihan ganda?
     */
    public function isPg()
    {
        return $this->jenis === 'pg';
    }

    /**
     * Apakah ulangan uraian?
     */
    public function isUraian()
    {
        return $this->jenis === 'uraian';
    }

    /**
     * Apakah ulangan campuran?
     */
    public function isCampuran()
    {
        return $this->jenis === 'campuran';
    }
}
