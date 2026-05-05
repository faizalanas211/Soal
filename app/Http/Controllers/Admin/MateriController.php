<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class MateriController extends Controller
{
    public function index()
    {
        $materis = Materi::with('mapel')->orderBy('urutan')->get();
        return view('admin.materi.index', compact('materis'));
    }

    public function create()
    {
        $mapels = Mapel::orderBy('nama_mapel')->get();
        return view('admin.materi.create', compact('mapels'));
    }

    public function store(Request $request)
    {
        // Debug logging
        Log::info('=== MATERI STORE DEBUG ===');
        Log::info('Has file? ' . ($request->hasFile('file') ? 'YES' : 'NO'));
        
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            Log::info('File name: ' . $file->getClientOriginalName());
            Log::info('File size: ' . $file->getSize() . ' bytes');
            Log::info('File MIME: ' . $file->getMimeType());
        }

        // 🔄 PERUBAHAN: 'konten' jadi nullable (boleh kosong)
        $request->validate([
            'judul' => 'required|max:255',
            'mapel_id' => 'required|exists:mapels,id',
            'konten' => 'nullable',  // <-- DIUBAH dari 'required'
            'urutan' => 'nullable|integer',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx|max:10240'
        ]);

        $data = $request->except('_token');
        
        // Set default urutan jika kosong
        if (empty($data['urutan'])) {
            $data['urutan'] = Materi::where('mapel_id', $data['mapel_id'])->max('urutan') + 1;
        }
        
        // Set default konten jika kosong
        if (empty($data['konten'])) {
            $data['konten'] = '-';
        }

        // Upload file jika ada
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            // Hapus karakter berbahaya dari nama file
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $originalName) . '.' . $extension;
            $filePath = $file->storeAs('materi_files', $safeName, 'public');
            $data['file'] = $filePath;
            
            Log::info('File saved to: ' . $filePath);
        }

        try {
            $materi = Materi::create($data);
            Log::info('Materi created with ID: ' . $materi->id . ', file: ' . ($materi->file ?? 'NULL'));
            
            return redirect()->route('admin.materi.index')
                ->with('success', 'Materi berhasil ditambahkan');
        } catch (\Exception $e) {
            Log::error('Error creating materi: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan materi: ' . $e->getMessage());
        }
    }

    public function show(Materi $materi)
    {
        return view('admin.materi.show', compact('materi'));
    }

    public function edit(Materi $materi)
    {
        $mapels = Mapel::orderBy('nama_mapel')->get();
        return view('admin.materi.edit', compact('materi', 'mapels'));
    }

    public function update(Request $request, Materi $materi)
    {
        // 🔄 PERUBAHAN: 'konten' jadi nullable (boleh kosong)
        $request->validate([
            'judul' => 'required|max:255',
            'mapel_id' => 'required|exists:mapels,id',
            'konten' => 'nullable',  // <-- DIUBAH dari 'required'
            'urutan' => 'nullable|integer',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx|max:10240'
        ]);

        $data = $request->except('_token', '_method');
        
        // Set default konten jika kosong
        if (empty($data['konten'])) {
            $data['konten'] = '-';
        }

        // Upload file baru jika ada
        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($materi->file && Storage::disk('public')->exists($materi->file)) {
                Storage::disk('public')->delete($materi->file);
                Log::info('Old file deleted: ' . $materi->file);
            }
            
            $file = $request->file('file');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $originalName) . '.' . $extension;
            $filePath = $file->storeAs('materi_files', $safeName, 'public');
            $data['file'] = $filePath;
            
            Log::info('New file saved to: ' . $filePath);
        }

        try {
            $materi->update($data);
            return redirect()->route('admin.materi.index')
                ->with('success', 'Materi berhasil diupdate');
        } catch (\Exception $e) {
            Log::error('Error updating materi: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mengupdate materi: ' . $e->getMessage());
        }
    }

    public function destroy(Materi $materi)
    {
        try {
            // Hapus file jika ada
            if ($materi->file && Storage::disk('public')->exists($materi->file)) {
                Storage::disk('public')->delete($materi->file);
                Log::info('File deleted: ' . $materi->file);
            }
            
            $materi->delete();
            return redirect()->route('admin.materi.index')
                ->with('success', 'Materi berhasil dihapus');
        } catch (\Exception $e) {
            Log::error('Error deleting materi: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal menghapus materi: ' . $e->getMessage());
        }
    }

    public function toggleStatus(Materi $materi)
    {
        try {
            $materi->update(['is_active' => !$materi->is_active]);
            return redirect()->back()->with('success', 'Status materi berhasil diubah');
        } catch (\Exception $e) {
            Log::error('Error toggling status: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengubah status materi');
        }
    }

    /**
     * =========================
     * DOWNLOAD FILE MATERI
     * =========================
     */
    public function download($id)
    {
        try {
            $materi = Materi::findOrFail($id);
            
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
            Log::error('Error downloading materi: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mendownload file: ' . $e->getMessage());
        }
    }
}