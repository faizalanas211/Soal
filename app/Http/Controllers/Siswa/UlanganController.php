<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Ulangan;
use App\Models\Jawaban;
use App\Models\HasilUlangan;
use App\Models\Mapel;
use App\Models\CurangLog;
use Illuminate\Http\Request;

class UlanganController extends Controller
{
    /**
     * =========================
     * DAFTAR ULANGAN SISWA (BELUM DIKERJAKAN)
     * =========================
     */
    public function index(Request $request)
    {
        $userId = auth()->id();

        $query = Ulangan::with('mapel')
            ->withCount('soal')
            ->whereDoesntHave('hasil', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->orderBy('created_at', 'desc');

        if ($request->filled('mapel')) {
            $query->where('mapel_id', $request->mapel);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun_ajaran', $request->tahun);
        }

        $ulangans = $query->get();
        $all_mapels = Mapel::orderBy('nama_mapel')->get();

        return view('siswa.ulangan.index', compact('ulangans', 'all_mapels'));
    }

    /**
     * =========================
     * RIWAYAT ULANGAN SISWA (SUDAH DIKERJAKAN)
     * =========================
     */
    public function riwayat(Request $request)
    {
        $userId = auth()->id();

        $query = Ulangan::with('mapel')
            ->withCount('soal')
            ->whereHas('hasil', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->with(['hasil' => function ($q) use ($userId) {
                $q->where('user_id', $userId);
            }])
            ->orderBy('created_at', 'desc');

        if ($request->filled('mapel')) {
            $query->where('mapel_id', $request->mapel);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun_ajaran', $request->tahun);
        }

        $ulangans = $query->get();
        $all_mapels = Mapel::orderBy('nama_mapel')->get();

        return view('siswa.ulangan.riwayat', compact('ulangans', 'all_mapels'));
    }

    /**
     * =========================
     * DETAIL ULANGAN
     * =========================
     */
    public function show(Ulangan $ulangan)
    {
        $sudahMengerjakan = HasilUlangan::where('user_id', auth()->id())
            ->where('ulangan_id', $ulangan->id)
            ->exists();

        $jumlahSoal = $ulangan->soal()->count();

        return view('siswa.ulangan.show', compact('ulangan', 'jumlahSoal', 'sudahMengerjakan'));
    }

    /**
     * =========================
     * MULAI ULANGAN (DENGAN ACAK SOAL)
     * =========================
     */
    public function mulai(Ulangan $ulangan)
    {
        $userId = auth()->id();
        
        $sudahMengerjakan = HasilUlangan::where('user_id', $userId)
            ->where('ulangan_id', $ulangan->id)
            ->exists();

        if ($sudahMengerjakan) {
            return redirect()
                ->route('siswa.ulangan.index')
                ->with('error', 'Ulangan ini sudah kamu kerjakan.');
        }

        // Buat record baru dengan status berlangsung
        HasilUlangan::create([
            'user_id' => $userId,
            'ulangan_id' => $ulangan->id,
            'status' => 'berlangsung',
            'waktu_mulai' => now(),
            'nilai' => 0,
        ]);

        // Ambil soal dengan opsi, lalu acak urutannya
        $soals = $ulangan->soal()->with('opsi')->get();
        $soals = $soals->shuffle();

        if ($soals->isEmpty()) {
            return redirect()
                ->route('siswa.ulangan.show', $ulangan->id)
                ->with('error', 'Soal belum tersedia.');
        }

        return view('siswa.ulangan.mulai', compact('ulangan', 'soals'));
    }

    /**
     * =========================
     * SUBMIT ULANGAN (FIX AUTO SUBMIT)
     * =========================
     */
    public function submit(Request $request, Ulangan $ulangan)
    {
        $request->validate([
            'jawaban' => 'nullable|array',
        ]);

        $user = auth()->user();

        // Ambil data hasil ulangan yang sedang BERLANGSUNG
        $hasil = HasilUlangan::where('user_id', $user->id)
            ->where('ulangan_id', $ulangan->id)
            ->where('status', 'berlangsung')
            ->first();

        // Jika tidak ada data berlangsung, cek apakah sudah selesai
        if (!$hasil) {
            $sudahSelesai = HasilUlangan::where('user_id', $user->id)
                ->where('ulangan_id', $ulangan->id)
                ->where('status', 'selesai')
                ->exists();
                
            if ($sudahSelesai) {
                return redirect()
                    ->route('siswa.ulangan.index')
                    ->with('error', 'Ulangan ini sudah kamu kerjakan.');
            }
            
            return redirect()
                ->route('siswa.ulangan.index')
                ->with('error', 'Data ujian tidak ditemukan. Silakan mulai ulangan dari awal.');
        }

        $jawabanSiswa = $request->jawaban ?? [];

        $totalSoal = 0;
        $jumlahBenar = 0;

        // Load soal dengan opsi
        $soals = $ulangan->soal()->with('opsi')->get();

        foreach ($soals as $soal) {
            $totalSoal++;
            $jawaban = $jawabanSiswa[$soal->id] ?? null;
            $benar = false;

            // PENILAIAN PILIHAN GANDA
            if ($soal->tipe === 'pg' && $jawaban !== null && $jawaban !== '') {
                // Cari opsi yang benar untuk soal ini
                $opsiBenar = $soal->opsi()->where('is_benar', 1)->first();
                
                if ($opsiBenar && $opsiBenar->opsi === $jawaban) {
                    $benar = true;
                    $jumlahBenar++;
                }
            }

            // PENILAIAN URAIAN (butuh koreksi manual)
            if ($soal->tipe === 'uraian') {
                $benar = false;
            }

            // SIMPAN JAWABAN
            Jawaban::create([
                'user_id'    => $user->id,
                'ulangan_id' => $ulangan->id,
                'soal_id'    => $soal->id,
                'jawaban'    => $jawaban,
                'benar'      => $benar,
            ]);
        }

        // HITUNG NILAI
        $nilai = $totalSoal > 0 ? round(($jumlahBenar / $totalSoal) * 100) : 0;

        // 🔄 PERBAIKAN: Hitung durasi dengan nilai absolut (positif)
        $durasiDetik = abs(now()->diffInSeconds($hasil->waktu_mulai));
        
        // UPDATE HASIL ULANGAN
        $hasil->update([
            'nilai' => $nilai,
            'status' => 'selesai',
            'waktu_selesai' => now(),
            'durasi_detik' => $durasiDetik,
        ]);

        return redirect()
            ->route('siswa.ulangan.index')
            ->with('success', 'Ulangan selesai. Nilai kamu: ' . $nilai);
    }

    /**
     * =========================
     * DETAIL HASIL ULANGAN (UNTUK RIWAYAT)
     * =========================
     */
    public function hasil(Ulangan $ulangan)
    {
        $userId = auth()->id();

        $hasil = HasilUlangan::where('user_id', $userId)
            ->where('ulangan_id', $ulangan->id)
            ->firstOrFail();

        $jawaban = Jawaban::where('user_id', $userId)
            ->where('ulangan_id', $ulangan->id)
            ->with('soal.opsi')
            ->get();

        $soals = $ulangan->soal()->with('opsi')->get();

        return view('siswa.ulangan.hasil', compact('ulangan', 'hasil', 'jawaban', 'soals'));
    }

    /**
     * =========================
     * CATAT KECURANGAN SISWA
     * =========================
     */
    public function catatKecurangan(Request $request)
    {
        $validated = $request->validate([
            'ulangan_id' => 'required|exists:ulangans,id',
            'jenis' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        CurangLog::create([
            'user_id' => auth()->id(),
            'ulangan_id' => $validated['ulangan_id'],
            'jenis_kecurangan' => $validated['jenis'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return response()->json(['success' => true]);
    }
}