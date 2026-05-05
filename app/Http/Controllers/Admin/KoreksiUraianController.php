<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HasilUlangan;
use App\Models\Jawaban;
use App\Models\Ulangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class KoreksiUraianController extends Controller
{
    public function index()
    {
        $ulangans = Ulangan::whereHas('soal', function($q) {
                $q->where('tipe', 'uraian');
            })
            ->whereHas('hasil', function($q) {
                $q->whereNotNull('nilai');
            })
            ->with('mapel')
            ->withCount(['hasil as jumlah_siswa' => function($q) {
                $q->whereNotNull('nilai');
            }])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.koreksi.index', compact('ulangans'));
    }

    public function siswa(Ulangan $ulangan)
    {
        $hasil = HasilUlangan::with('user')
            ->where('ulangan_id', $ulangan->id)
            ->get();

        return view('admin.koreksi.siswa', compact('ulangan', 'hasil'));
    }

    public function show(Ulangan $ulangan, HasilUlangan $hasil)
    {
        $jawabans = Jawaban::with('soal')
            ->where('ulangan_id', $ulangan->id)
            ->where('user_id', $hasil->user_id)
            ->whereHas('soal', function($q) {
                $q->where('tipe', 'uraian');
            })
            ->get();

        return view('admin.koreksi.show', compact('ulangan', 'hasil', 'jawabans'));
    }

    public function nilai(Request $request, Ulangan $ulangan, HasilUlangan $hasil)
    {
        // Debug: log semua request
        Log::info('DATA REQUEST KOREKSI:', $request->all());

        // Ambil semua jawaban siswa untuk ulangan ini
        $jawabans = Jawaban::with('soal')
            ->where('ulangan_id', $ulangan->id)
            ->where('user_id', $hasil->user_id)
            ->get();

        $totalPG = 0;
        $benarPG = 0;
        $totalNilaiUraian = 0;
        $jumlahUraian = 0;

        foreach ($jawabans as $jawaban) {
            if ($jawaban->soal->tipe === 'pg') {
                $totalPG++;
                if ($jawaban->benar) {
                    $benarPG++;
                }
            }

            if ($jawaban->soal->tipe === 'uraian') {
                $jumlahUraian++;
                
                // Cek apakah ada input nilai dari form
                $nilai = 75; // default nilai
                if ($request->has('nilai_uraian') && isset($request->nilai_uraian[$jawaban->id])) {
                    $nilai = (int) $request->nilai_uraian[$jawaban->id];
                    $nilai = max(0, min(100, $nilai));
                }
                
                // Update jawaban
                $jawaban->update([
                    'nilai_uraian' => $nilai,
                    'is_koreksi' => true,
                ]);
                
                $totalNilaiUraian += $nilai;
                
                Log::info("Update jawaban ID {$jawaban->id} - nilai: {$nilai}, is_koreksi: true");
            }
        }

        // Hitung nilai
        $nilaiPG = $totalPG > 0 ? round(($benarPG / $totalPG) * 100) : 0;
        $nilaiUraianRata = $jumlahUraian > 0 ? round($totalNilaiUraian / $jumlahUraian) : 0;
        $nilaiAkhir = round(($nilaiPG + $nilaiUraianRata) / 2);

        // Update hasil ulangan
        $hasil->update(['nilai' => $nilaiAkhir]);

        Log::info("Nilai akhir untuk {$hasil->user->name}: PG={$nilaiPG}, Uraian={$nilaiUraianRata}, Total={$nilaiAkhir}");

        return redirect()
            ->route('admin.koreksi.siswa', $ulangan->id)
            ->with('success', "Nilai berhasil disimpan untuk {$hasil->user->name} (Total: {$nilaiAkhir})");
    }
}