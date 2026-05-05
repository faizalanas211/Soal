<?php

namespace App\Http\Controllers;

use App\Models\Ulangan;
use App\Models\HasilUlangan;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * =========================
     * DASHBOARD ADMIN (DEFAULT)
     * =========================
     */
    public function index()
    {
        return view('dashboard.index');
    }

    /**
     * =========================
     * DASHBOARD SISWA (main.blade.php)
     * =========================
     */
    public function siswa()
    {
        $user = Auth::user();
        
        // Cek apakah user memiliki relasi siswa
        if (!$user->siswa) {
            return view('dashboard.main', [
                'totalUlangan' => 0,
                'sudahMengerjakan' => 0,
                'belumMengerjakan' => 0,
                'rataRataNilai' => 0,
                'daftarUlangan' => collect(),
                'grafikNilai' => ['labels' => ['Belum Ada Data'], 'values' => [0]]
            ]);
        }
        
        $siswa = $user->siswa;
        
        // Ambil semua ulangan
        $semuaUlangan = Ulangan::with('mapel')->get();
        $totalUlangan = $semuaUlangan->count();
        
        // Ambil hasil ulangan siswa
        $hasilUlangan = HasilUlangan::where('user_id', $user->id)->get()->keyBy('ulangan_id');
        
        $sudahMengerjakan = $hasilUlangan->count();
        $belumMengerjakan = $totalUlangan - $sudahMengerjakan;
        
        // Rata-rata nilai
        $rataRataNilai = $hasilUlangan->avg('nilai') ? round($hasilUlangan->avg('nilai')) : 0;
        
        // Daftar ulangan dengan status
        $daftarUlangan = $semuaUlangan->map(function($ulangan) use ($hasilUlangan) {
            $ulangan->sudah_dikerjakan = $hasilUlangan->has($ulangan->id);
            $ulangan->nilai_siswa = $hasilUlangan[$ulangan->id]->nilai ?? null;
            return $ulangan;
        });
        
        // Data grafik (hanya ulangan yang sudah dikerjakan)
        $ulanganSelesai = $daftarUlangan->where('sudah_dikerjakan', true);
        
        $grafikNilai = [
            'labels' => $ulanganSelesai->take(10)->pluck('judul')->toArray(),
            'values' => $ulanganSelesai->take(10)->pluck('nilai_siswa')->toArray()
        ];
        
        // Jika belum ada ulangan yang dikerjakan, tampilkan data kosong
        if (empty($grafikNilai['labels'])) {
            $grafikNilai = [
                'labels' => ['Belum Ada Data'],
                'values' => [0]
            ];
        }
        
        return view('dashboard.main', compact(
            'totalUlangan', 
            'sudahMengerjakan', 
            'belumMengerjakan', 
            'rataRataNilai', 
            'daftarUlangan', 
            'grafikNilai'
        ));
    }
}