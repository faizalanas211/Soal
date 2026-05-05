<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Tampilkan daftar kelas
     */
    public function index()
    {
        // Mengambil semua data kelas diurutkan berdasarkan nama
        $all_kelas = Kelas::orderBy('nama_kelas', 'asc')->get();
        return view('admin.kelas.index', compact('all_kelas'));
    }

    /**
     * Form tambah kelas (opsional jika ingin dipisah, 
     * tapi biasanya cukup pakai modal di halaman index)
     */
    public function create()
    {
        return view('admin.kelas.create');
    }

    /**
     * Simpan data kelas baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|unique:kelas,nama_kelas|max:100',
            'jurusan'    => 'required|string|max:50',
            'pengampu'   => 'required|string|max:255',
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'jurusan'    => $request->jurusan,
            'pengampu'   => $request->pengampu,
        ]);

        return redirect()->route('admin.kelas.index')
                         ->with('success', 'Kelas berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit kelas
     */
    public function edit(Kelas $kela) // Pastikan parameter sesuai (Laravel otomatis bind model)
    {
        $kelas = $kela;
        return view('admin.kelas.edit', compact('kelas'));
    }

    /**
     * Update data kelas
     */
    public function update(Request $request, Kelas $kela)
    {
        $request->validate([
            'nama_kelas' => 'required|max:100|unique:kelas,nama_kelas,' . $kela->id,
            'jurusan'    => 'required|string|max:50',
            'pengampu'   => 'required|string|max:255',
        ]);

        $kela->update($request->all());

        return redirect()->route('admin.kelas.index')
                         ->with('success', 'Data kelas berhasil diubah!');
    }

    /**
     * Hapus kelas
     */
    public function destroy(Kelas $kela)
    {
        $kela->delete();

        return redirect()->route('admin.kelas.index')
                         ->with('success', 'Kelas berhasil dihapus!');
    }
}