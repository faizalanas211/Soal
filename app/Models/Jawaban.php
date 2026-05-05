<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jawaban extends Model
{
    protected $fillable = [
        'user_id',
        'ulangan_id',
        'soal_id',
        'jawaban',
        'benar',
    ];
    public function soal()
    {
    return $this->belongsTo(\App\Models\Soal::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

}

