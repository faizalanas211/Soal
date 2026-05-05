<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index()
{
    // Gunakan paginate(10) agar fungsi links() di view tidak error
    $mapels = Mapel::orderBy('nama_mapel', 'asc')->paginate(10); 
    return view('admin.mapel.index', compact('mapels'));
}

    // Fungsi create dihapus jika kamu pakai MODAL (lebih ringkas & mewah)
    // Tapi jika ingin tetap pakai halaman terpisah, biarkan saja.

    public function store(Request $request)
    {
        // Validasi sesuai kebutuhan baru: Nama, Kelompok, dan Pengampu
        $request->validate([
            'nama_mapel'      => 'required|unique:mapels,nama_mapel',
            'kelompok_mapel'  => 'required',
            'pengampu'        => 'required'
        ]);

        Mapel::create([
            'nama_mapel'     => $request->nama_mapel,
            'kelompok_mapel' => $request->kelompok_mapel,
            'pengampu'       => $request->pengampu,
        ]);

        return redirect()
            ->route('admin.mapel.index')
            ->with('success', 'Mata Pelajaran berhasil ditambahkan');
    }

    public function show(Mapel $mapel)
    {
        // Ini nantinya bisa dipakai untuk melihat statistik soal di mapel tersebut
        return view('admin.mapel.show', compact('mapel'));
    }

    /**
     * Hapus Mata Pelajaran
     */
    public function destroy(Mapel $mapel)
    {
        $mapel->delete();
        return redirect()->back()->with('success', 'Mata Pelajaran berhasil dihapus');
    }
}