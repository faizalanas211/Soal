<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulangan;
use App\Models\Soal;
use App\Models\OpsiSoal;
use Illuminate\Http\Request;

class SoalController extends Controller
{
    /**
     * =========================
     * HALAMAN KELOLA SOAL
     * =========================
     */
    public function index(Ulangan $ulangan)
    {
        $soals = Soal::where('ulangan_id', $ulangan->id)
            ->orderBy('id')
            ->get();

        return view('admin.soal.index', compact('ulangan', 'soals'));
    }

    /**
     * =========================
     * SIMPAN SOAL
     * =========================
     */
    public function store(Request $request, Ulangan $ulangan)
    {
        $request->validate([
            'pertanyaan' => 'required|string',
            'tipe'       => 'required|in:pg,uraian',
        ]);

        $soal = Soal::create([
            'ulangan_id' => $ulangan->id,
            'pertanyaan' => $request->pertanyaan,
            'tipe'       => $request->tipe,
        ]);

        // ================= PILIHAN GANDA =================
        if ($request->tipe === 'pg') {
            foreach (['A','B','C','D'] as $opsi) {
                OpsiSoal::create([
                    'soal_id'  => $soal->id,
                    'opsi'     => $opsi,
                    'teks'     => $request->input("opsi_$opsi"),
                    'is_benar' => $request->jawaban === $opsi ? 1 : 0,
                ]);
            }
        }

        return redirect()
            ->route('admin.soal.index', $ulangan->id)
            ->with('success', 'Soal berhasil ditambahkan');
    }

    /**
     * =========================
     * UPDATE SOAL
     * =========================
     */
    public function update(Request $request, Ulangan $ulangan, Soal $soal)
    {
        $request->validate([
            'pertanyaan' => 'required|string',
        ]);

        // update pertanyaan
        $soal->update([
            'pertanyaan' => $request->pertanyaan,
        ]);

        // update opsi jika PG
        if ($soal->tipe === 'pg') {
            foreach ($soal->opsi as $opsi) {
                $opsi->update([
                    'teks'     => $request->input("opsi_{$opsi->opsi}"),
                    'is_benar' => $request->jawaban === $opsi->opsi ? 1 : 0,
                ]);
            }
        }

        return redirect()
            ->route('admin.soal.index', $ulangan->id)
            ->with('success', 'Soal berhasil diperbarui');
    }

    /**
     * =========================
     * HAPUS SOAL
     * =========================
     */
    public function destroy(Ulangan $ulangan, Soal $soal)
    {
        // hapus opsi dulu jika PG
        if ($soal->tipe === 'pg') {
            OpsiSoal::where('soal_id', $soal->id)->delete();
        }

        // hapus soal
        $soal->delete();

        return redirect()
            ->route('admin.soal.index', $ulangan->id)
            ->with('success', 'Soal berhasil dihapus');
    }
}
