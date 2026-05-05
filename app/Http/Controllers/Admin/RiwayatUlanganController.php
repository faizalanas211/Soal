<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulangan;
use App\Models\Siswa;
use App\Models\HasilUlangan;
use Illuminate\Http\Request;

class RiwayatUlanganController extends Controller
{
    /**
     * =========================
     * RIWAYAT ULANGAN (ADMIN) - DAFTAR UJIAN
     * =========================
     */
    public function index()
    {
        $ulangans = Ulangan::with('mapel')
            ->withCount('hasil')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.riwayat.index', compact('ulangans'));
    }

    /**
     * =========================
     * RIWAYAT ULANGAN (ADMIN) - DETAIL SISWA PER UJIAN
     * =========================
     */
    public function detail(Ulangan $ulangan)
    {
        // Ambil semua siswa (dari master siswa)
        $siswas = Siswa::with(['user', 'kelas'])
            ->whereHas('user', function($q) {
                $q->where('role', 'siswa');
            })
            ->orderBy('nama', 'asc')
            ->get();
        
        // Ambil hasil ulangan yang sudah ada
        $hasil = HasilUlangan::where('ulangan_id', $ulangan->id)
            ->get()
            ->keyBy('user_id');
        
        return view('admin.riwayat.detail', compact('ulangan', 'siswas', 'hasil'));
    }
}