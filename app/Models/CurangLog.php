<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurangLog extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     */
    protected $table = 'curang_logs';

    /**
     * Field yang boleh diisi (mass assignable)
     */
    protected $fillable = [
        'user_id',
        'ulangan_id',
        'jenis_kecurangan',
        'keterangan',
    ];

    /**
     * Field yang tidak boleh diisi (opsional, untuk keamanan)
     */
    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    /**
     * Relasi ke tabel users
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke tabel ulangans
     */
    public function ulangan()
    {
        return $this->belongsTo(Ulangan::class);
    }
}