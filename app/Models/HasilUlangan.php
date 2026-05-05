<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HasilUlangan extends Model
{
    use HasFactory;

    protected $table = 'hasil_ulangans';

    protected $fillable = [
        'user_id',
        'ulangan_id',
        'nilai',
        'status',
        'waktu_mulai',
        'waktu_selesai',
        'durasi_detik',
        'urutan_soal',
    ];

    /**
     * =========================
     * RELATIONSHIP
     * =========================
     */

    /**
     * Hasil milik satu Ulangan
     */
    public function ulangan()
    {
        return $this->belongsTo(Ulangan::class);
    }

    /**
     * Hasil milik satu User (Siswa)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * =========================
     * ACCESSORS & MUTATORS
     * =========================
     */

    /**
     * Format durasi dari detik ke MM:SS
     */
    public function getDurasiFormatAttribute()
    {
        if ($this->durasi_detik) {
            $menit = floor($this->durasi_detik / 60);
            $detik = $this->durasi_detik % 60;
            return sprintf('%02d:%02d', $menit, $detik);
        }
        return '-';
    }

    /**
     * Status dalam Bahasa Indonesia
     */
    public function getStatusTextAttribute()
    {
        $statusMap = [
            'belum' => 'Belum',
            'berlangsung' => 'Berlangsung',
            'selesai' => 'Selesai',
        ];
        return $statusMap[$this->status] ?? 'Selesai';
    }

    /**
     * Cek apakah lulus (nilai >= 75)
     */
    public function getIsLulusAttribute()
    {
        return $this->nilai >= 75;
    }
}