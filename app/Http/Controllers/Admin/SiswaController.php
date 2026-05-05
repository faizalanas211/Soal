<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Imports\SiswaImport;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    /**
     * =========================
     * TAMPILKAN DAFTAR SISWA
     * =========================
     * REVISI: Hanya tampilkan siswa dengan role = 'siswa'
     */
    public function index()
    {
        // Hanya tampilkan siswa yang user-nya berrole 'siswa'
        $siswas = Siswa::with(['kelas', 'user'])
            ->whereHas('user', function($query) {
                $query->where('role', 'siswa');
            })
            ->orderBy('nama', 'asc')
            ->paginate(10);
        
        // Untuk filter dropdown
        $classes = Kelas::orderBy('nama_kelas', 'asc')->get();
        
        // Hitung jumlah siswa per kelas (hanya role siswa)
        $kelasXCount = Siswa::whereHas('kelas', function($q) {
            $q->where('nama_kelas', 'LIKE', 'X%');
        })->whereHas('user', function($q) {
            $q->where('role', 'siswa');
        })->count();
        
        $kelasXICount = Siswa::whereHas('kelas', function($q) {
            $q->where('nama_kelas', 'LIKE', 'XI%');
        })->whereHas('user', function($q) {
            $q->where('role', 'siswa');
        })->count();
        
        $kelasXIICount = Siswa::whereHas('kelas', function($q) {
            $q->where('nama_kelas', 'LIKE', 'XII%');
        })->whereHas('user', function($q) {
            $q->where('role', 'siswa');
        })->count();
        
        return view('admin.daftar.index', compact('siswas', 'classes', 'kelasXCount', 'kelasXICount', 'kelasXIICount'));
    }

    /**
     * =========================
     * FORM TAMBAH SISWA
     * =========================
     */
    public function create()
    {
        // Ambil semua data kelas untuk dropdown
        $classes = Kelas::orderBy('nama_kelas', 'asc')->get();
        
        return view('admin.daftar.create', compact('classes'));
    }

    /**
     * =========================
     * SIMPAN SISWA (MANUAL)
     * =========================
     * REVISI: Isi nip dengan NIS, username bisa manual atau pakai NIS
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis'       => 'required|unique:siswas,nis|unique:users,nip',
            'nama'      => 'required|string|max:255',
            'kelas_id'  => 'required|exists:kelas,id',
            'password'  => 'required|min:4',
        ]);

        // 1️⃣ Buat akun login siswa
        $user = User::create([
            'name'       => $request->nama,
            'username'   => $request->username ?? $request->nis,
            'email'      => $request->email ?? $request->nis . '@student.local',
            'nip'        => $request->nis, // NIP diisi dengan NIS
            'password'   => Hash::make($request->password),
            'pegawai_id' => null,
            'role'       => 'siswa',
        ]);

        // 2️⃣ Simpan ke tabel siswas dengan kelas_id
        Siswa::create([
            'nis'       => $request->nis,
            'nama'      => $request->nama,
            'kelas_id'  => $request->kelas_id,
            'user_id'   => $user->id,
        ]);

        return redirect()
            ->route('admin.daftar.index')
            ->with('success', 'Siswa berhasil ditambahkan');
    }

    /**
     * =========================
     * DETAIL SISWA (HALAMAN SHOW)
     * =========================
     */
    public function show($id)
    {
        $siswa = Siswa::with(['kelas', 'user'])->findOrFail($id);
        
        // Redirect ke index jika siswa bukan role siswa
        if ($siswa->user && $siswa->user->role !== 'siswa') {
            return redirect()->route('admin.daftar.index')->with('error', 'Data tidak ditemukan');
        }
        
        $ulanganDikerjakan = 0;
        $rataRataNilai = '-';
        
        return view('admin.daftar.show', compact('siswa', 'ulanganDikerjakan', 'rataRataNilai'));
    }

    /**
     * =========================
     * FORM EDIT SISWA
     * =========================
     */
    public function edit($id)
    {
        $siswa = Siswa::with(['kelas', 'user'])->findOrFail($id);
        
        // Redirect ke index jika siswa bukan role siswa
        if ($siswa->user && $siswa->user->role !== 'siswa') {
            return redirect()->route('admin.daftar.index')->with('error', 'Data tidak ditemukan');
        }
        
        $classes = Kelas::orderBy('nama_kelas', 'asc')->get();
        
        return view('admin.daftar.edit', compact('siswa', 'classes'));
    }

    /**
     * =========================
     * UPDATE SISWA
     * =========================
     */
    public function update(Request $request, $id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);
        
        // Cegah update admin
        if ($siswa->user && $siswa->user->role !== 'siswa') {
            return redirect()->route('admin.daftar.index')->with('error', 'Tidak dapat mengedit data admin');
        }
        
        $request->validate([
            'nis'       => 'required|unique:siswas,nis,' . $id,
            'nama'      => 'required|string|max:255',
            'kelas_id'  => 'required|exists:kelas,id',
            'email'     => 'nullable|email|unique:users,email,' . ($siswa->user ? $siswa->user->id : 'NULL'),
        ]);
        
        // Update data siswa
        $siswa->update([
            'nis'       => $request->nis,
            'nama'      => $request->nama,
            'kelas_id'  => $request->kelas_id,
        ]);
        
        // Update user terkait
        if ($siswa->user) {
            $userData = [
                'name'     => $request->nama,
                'username' => $request->nis, // NIS sebagai username login
            ];
            
            // Update email jika diisi
            if ($request->filled('email')) {
                $userData['email'] = $request->email;
            }
            
            // Update password jika diisi
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            
            $siswa->user->update($userData);
        }
        
        return redirect()
            ->route('admin.daftar.index')
            ->with('success', 'Data siswa berhasil diupdate');
    }

    /**
     * =========================
     * HAPUS SISWA
     * =========================
     */
    public function destroy($id)
    {
        $siswa = Siswa::with('user')->findOrFail($id);
        
        // Cegah hapus admin
        if ($siswa->user && $siswa->user->role !== 'siswa') {
            return redirect()->route('admin.daftar.index')->with('error', 'Tidak dapat menghapus data admin');
        }
        
        // Hapus user terkait
        if ($siswa->user) {
            $siswa->user->delete();
        }
        
        // Hapus siswa
        $siswa->delete();
        
        return redirect()
            ->route('admin.daftar.index')
            ->with('success', 'Data siswa berhasil dihapus');
    }

    /**
     * =========================
     * RESET PASSWORD SISWA
     * =========================
     */
    public function resetPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|min:4|confirmed',
        ]);
        
        $siswa = Siswa::with('user')->findOrFail($id);
        
        // Cegah reset password admin
        if ($siswa->user && $siswa->user->role !== 'siswa') {
            return redirect()->route('admin.daftar.index')->with('error', 'Tidak dapat reset password admin');
        }
        
        if ($siswa->user) {
            $siswa->user->update([
                'password' => Hash::make($request->password)
            ]);
        }
        
        return redirect()
            ->route('admin.daftar.index')
            ->with('success', 'Password berhasil direset untuk siswa ' . $siswa->nama);
    }

    /**
     * =========================
     * GET JSON SISWA (UNTUK MODAL DETAIL)
     * =========================
     */
    public function getJson($id)
    {
        $siswa = Siswa::with(['kelas', 'user'])->findOrFail($id);
        
        if ($siswa->user && $siswa->user->role !== 'siswa') {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
        
        return response()->json([
            'id'       => $siswa->id,
            'nis'      => $siswa->nis,
            'nama'     => $siswa->nama,
            'kelas'    => $siswa->kelas->nama_kelas ?? '-',
            'username' => $siswa->user->username ?? $siswa->nis,
            'email'    => $siswa->user->email ?? '-',
        ]);
    }

    /**
     * =========================
     * IMPORT SISWA VIA EXCEL
     * =========================
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new SiswaImport, $request->file('file'));

        return redirect()
            ->route('admin.daftar.index')
            ->with('success', 'Data siswa berhasil diimport');
    }
}