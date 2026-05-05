<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materis';

    protected $fillable = [
        'judul',
        'deskripsi',
        'konten',
        'mapel_id',
        'link_video',
        'file',
        'urutan',
        'is_active'
    ];

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }
}