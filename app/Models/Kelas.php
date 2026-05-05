<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas'; // Nama tabelnya
    protected $fillable = ['nama_kelas', 'jurusan', 'pengampu'];
}