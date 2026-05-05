<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class MateriController extends Controller
{
    public function index()
    {
        // Ambil materi yang aktif, urutkan berdasarkan urutan
        $materis = Materi::with('mapel')
            ->where('is_active', true)
            ->orderBy('urutan', 'asc')
            ->get();

        return view('siswa.materi.index', compact('materis'));
    }

    public function show($id)
    {
        // Ambil detail materi berdasarkan ID
        $materi = Materi::with('mapel')
            ->where('is_active', true)
            ->findOrFail($id);

        return view('siswa.materi.show', compact('materi'));
    }

    /**
     * =========================
     * DOWNLOAD FILE MATERI
     * =========================
     */
    public function download($id)
    {
        try {
            $materi = Materi::where('is_active', true)->findOrFail($id);
            
            // Cek apakah file ada
            if (!$materi->file || !Storage::disk('public')->exists($materi->file)) {
                return redirect()->back()->with('error', 'File tidak ditemukan');
            }
            
            // Path lengkap file
            $filePath = Storage::disk('public')->path($materi->file);
            
            // Ekstensi file
            $extension = pathinfo($materi->file, PATHINFO_EXTENSION);
            
            // Nama file untuk download (pakai judul materi)
            $fileName = $materi->judul . '.' . $extension;
            
            // MIME type file
            $mimeType = Storage::disk('public')->mimeType($materi->file);
            
            // Download dengan response yang benar
            return response()->download($filePath, $fileName, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
            ]);
        } catch (\Exception $e) {
            Log::error('Error downloading materi siswa: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mendownload file: ' . $e->getMessage());
        }
    }
}