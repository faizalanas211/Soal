<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpsiSoal extends Model
{
    protected $fillable = [
        'soal_id',
        'opsi',
        'teks',
        'is_benar',
    ];

    public function soal()
    {
        return $this->belongsTo(Soal::class);
    }
}
