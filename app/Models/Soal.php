<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    use HasFactory;

    /**
     * Field yang boleh diisi oleh admin
     */
    protected $fillable = [
        'ulangan_id',
        'pertanyaan',
        'tipe',      // pg | uraian
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'jawaban',   // jawaban BENAR (A/B/C/D atau teks uraian)
    ];

    /**
     * =========================
     * RELATIONSHIP
     * =========================
     */

    /**
     * Soal milik satu Ulangan
     */
    public function ulangan()
    {
        return $this->belongsTo(Ulangan::class, 'ulangan_id');
    }

    /**
     * Relasi ke jawaban siswa
     */
    public function jawabanSiswa()
    {
        return $this->hasMany(Jawaban::class, 'soal_id');
    }

    /**
     * Relasi ke opsi soal (untuk struktur yang lebih rapi)
     */
    public function opsi()
    {
        return $this->hasMany(OpsiSoal::class);
    }

    /**
     * =========================
     * HELPER METHOD
     * =========================
     */

    /**
     * Apakah soal pilihan ganda?
     */
    public function isPg()
    {
        return $this->tipe === 'pg';
    }

    /**
     * Apakah soal uraian?
     */
    public function isUraian()
    {
        return $this->tipe === 'uraian';
    }

    /**
     * =========================
     * GETTER UNTUK OPSI (DARI KOLOM LANGSUNG)
     * =========================
     */

    /**
     * Ambil opsi A (dari kolom opsi_a)
     */
    public function getOpsiA()
    {
        return $this->opsi_a;
    }

    /**
     * Ambil opsi B (dari kolom opsi_b)
     */
    public function getOpsiB()
    {
        return $this->opsi_b;
    }

    /**
     * Ambil opsi C (dari kolom opsi_c)
     */
    public function getOpsiC()
    {
        return $this->opsi_c;
    }

    /**
     * Ambil opsi D (dari kolom opsi_d)
     */
    public function getOpsiD()
    {
        return $this->opsi_d;
    }

    /**
     * Ambil semua opsi dalam bentuk array
     */
    public function getAllOpsi()
    {
        return [
            'A' => $this->opsi_a,
            'B' => $this->opsi_b,
            'C' => $this->opsi_c,
            'D' => $this->opsi_d,
        ];
    }

    /**
     * =========================
     * ACAK OPSI JAWABAN (UNTUK SISWA)
     * =========================
     * REVISI: Mengacak urutan opsi pilihan ganda
     */
    public function opsiAcak()
    {
        $opsiData = $this->getAllOpsi();
        
        // Filter opsi yang tidak kosong
        $filtered = array_filter($opsiData, function($value) {
            return !is_null($value) && $value !== '';
        });
        
        // Acak urutan
        $keys = array_keys($filtered);
        shuffle($keys);
        
        $result = [];
        foreach ($keys as $key) {
            $result[$key] = $filtered[$key];
        }
        
        return $result;
    }

    /**
     * Mendapatkan huruf opsi yang benar
     */
    public function getJawabanHuruf()
    {
        return $this->jawaban;
    }
}