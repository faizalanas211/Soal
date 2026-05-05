<?php

namespace App\Http\Controllers;

use App\Models\Ulangan;
use App\Models\HasilUlangan;
use App\Models\Siswa;
use App\Models\Mapel;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * =========================
     * DASHBOARD ADMIN (DINAMIS)
     * =========================
     */
    public function admin()
    {
        // Total siswa
        $totalSiswa = Siswa::whereHas('user', function($q) {
            $q->where('role', 'siswa');
        })->count();

        // Total ulangan
        $totalUlangan = Ulangan::count();

        // Total mapel
        $totalMapel = Mapel::count();

        // Total kelas
        $totalKelas = Kelas::count();

        // Data chart per mapel
        $mapels = Mapel::all();
        $chartLabels = [];
        $chartLulus = [];
        $chartTidakLulus = [];

        foreach ($mapels as $mapel) {
            $ulanganIds = Ulangan::where('mapel_id', $mapel->id)->pluck('id');
            $hasil = HasilUlangan::whereIn('ulangan_id', $ulanganIds)->get();

            $lulus = $hasil->filter(function($h) { return $h->nilai >= 75; })->count();
            $tidakLulus = $hasil->filter(function($h) { return $h->nilai < 75; })->count();

            if ($lulus > 0 || $tidakLulus > 0) {
                $chartLabels[] = $mapel->nama_mapel;
                $chartLulus[] = $lulus;
                $chartTidakLulus[] = $tidakLulus;
            }
        }

        // Persentase kelulusan
        $totalHasil = HasilUlangan::count();
        $totalLulus = HasilUlangan::where('nilai', '>=', 75)->count();
        $persenLulus = $totalHasil > 0 ? round(($totalLulus / $totalHasil) * 100) : 0;
        $persenTidakLulus = 100 - $persenLulus;

        // Aktivitas terbaru
        $aktivitasTerbaru = HasilUlangan::with(['user', 'ulangan.mapel'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $chartData = [
            'labels' => $chartLabels,
            'lulus' => $chartLulus,
            'tidakLulus' => $chartTidakLulus
        ];

        return view('dashboard.admin', compact(
            'totalSiswa', 
            'totalUlangan',
            'totalMapel',
            'totalKelas',
            'persenLulus', 
            'persenTidakLulus', 
            'aktivitasTerbaru', 
            'chartData'
        ));
    }

    /**
     * =========================
     * DASHBOARD SISWA (DINAMIS)
     * =========================
     */
    public function siswa()
    {
        $user = Auth::user();
        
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
        
        // Data grafik
        $ulanganSelesai = $daftarUlangan->where('sudah_dikerjakan', true);
        
        $grafikNilai = [
            'labels' => $ulanganSelesai->take(10)->pluck('judul')->toArray(),
            'values' => $ulanganSelesai->take(10)->pluck('nilai_siswa')->toArray()
        ];
        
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