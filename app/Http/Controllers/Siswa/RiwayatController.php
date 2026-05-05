<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\HasilUlangan;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    /**
     * =========================
     * RIWAYAT ULANGAN SISWA
     * =========================
     */
    public function index()
    {
        $riwayats = HasilUlangan::with('ulangan.mapel')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($riwayat) {
                // Format durasi dari detik ke MM:SS (hanya tambahan, tidak mengubah data asli)
                if ($riwayat->durasi_detik) {
                    $menit = floor($riwayat->durasi_detik / 60);
                    $detik = $riwayat->durasi_detik % 60;
                    $riwayat->durasi_format = sprintf('%02d:%02d', $menit, $detik);
                } else {
                    $riwayat->durasi_format = '-';
                }
                
                return $riwayat;
            });

        return view('siswa.riwayat.index', compact('riwayats'));
    }
}