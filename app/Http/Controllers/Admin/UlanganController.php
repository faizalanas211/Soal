<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ulangan;
use App\Models\Mapel;

class UlanganController extends Controller
{
    /**
     * TAMPILKAN DAFTAR ULANGAN
     * Revisi: Sinkronisasi parameter dengan web.php agar data muncul
     */
    public function index(Request $request, $mapel = null)
    {
        // Jika $mapel berisi ID atau Slug dari rute
        if ($mapel) {
            // Kondisi 1: Tampil per Mapel spesifik
            // Kita pastikan $mapel adalah instance model
            $mapelData = Mapel::findOrFail($mapel);
            
            $ulangans = Ulangan::where('mapel_id', $mapelData->id)
                ->orderBy('created_at', 'desc')
                ->get();

            return view('admin.ulangan.index', [
                'mapel' => $mapelData, 
                'ulangans' => $ulangans
            ]);
        } else {
            // Kondisi 2: Tampil SEMUA (Klik dari Sidebar "Daftar Ujian")
            $ulangans = Ulangan::with('mapel')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            // Kita gunakan view yang sama tapi mapel di-set null
            return view('admin.ulangan.index', [
                'mapel' => null, 
                'ulangans' => $ulangans
            ]);
        }
    }

    /**
     * SIMPAN ULANGAN BARU
     * Tetap sama, tidak ada perubahan logika
     */
    public function store(Request $request)
    {
        $request->validate([
            'mapel_id' => 'required|exists:mapels,id',
            'judul'    => 'required|string|max:255',
            'jenis'    => 'required|in:pg,uraian,campuran',
            'durasi'   => 'required|integer|min:1',
        ]);

        Ulangan::create([
            'mapel_id' => $request->mapel_id,
            'judul'    => $request->judul,
            'jenis'    => $request->jenis,
            'durasi'   => $request->durasi,
        ]);

        return redirect()
            ->route('admin.ulangan.index', $request->mapel_id)
            ->with('success', 'Ulangan berhasil ditambahkan');
    }
}