<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\FingerprintController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\BarangController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/* ================= ADMIN ================= */
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\SoalController;
use App\Http\Controllers\Admin\UlanganController;
use App\Http\Controllers\Admin\KoreksiUraianController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MateriController as AdminMateriController;
use App\Http\Controllers\Admin\RiwayatUlanganController;
use App\Http\Controllers\Admin\AdminManagementController;

/* ================= SISWA ================= */
use App\Http\Controllers\Siswa\UlanganController as SiswaUlanganController;
use App\Http\Controllers\Siswa\RiwayatController;
use App\Http\Controllers\Siswa\MateriController as SiswaMateriController;

/*
|--------------------------------------------------------------------------
| GUEST
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginAction'])->name('loginAction');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    // REVISI: Dashboard admin pake controller, bukan view statis
    Route::get('/dashboard-admin', [DashboardController::class, 'admin'])->name('dashboard.admin');

    // Dashboard siswa pake controller
    Route::get('/dashboard-siswa', [DashboardController::class, 'siswa'])->name('dashboard.siswa');

    /*
    |--------------------------------------------------------------------------
    | ================= ADMIN =================
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->name('admin.')->group(function () {

        /* ===== MASTER KELAS ===== */
        Route::resource('kelas', KelasController::class);

        /* ===== SISWA (DAFTAR SISWA) ===== */
        // Index & Create
        Route::get('daftar', [SiswaController::class, 'index'])->name('daftar.index');
        Route::get('daftar/create', [SiswaController::class, 'create'])->name('daftar.create');
        Route::post('daftar', [SiswaController::class, 'store'])->name('daftar.store');
        
        // Import Excel
        Route::post('daftar/import', [SiswaController::class, 'import'])->name('daftar.import');
        
        // Show, Edit, Update, Delete
        Route::get('daftar/{siswa}', [SiswaController::class, 'show'])->name('daftar.show');
        Route::get('daftar/{siswa}/edit', [SiswaController::class, 'edit'])->name('daftar.edit');
        Route::put('daftar/{siswa}', [SiswaController::class, 'update'])->name('daftar.update');
        Route::delete('daftar/{siswa}', [SiswaController::class, 'destroy'])->name('daftar.destroy');
        
        // Reset Password
        Route::put('daftar/{siswa}/reset-password', [SiswaController::class, 'resetPassword'])->name('daftar.reset-password');

        /* ===== MAPEL ===== */
        Route::resource('mapel', MapelController::class);

        /* ===== ULANGAN ===== */
        // Rute untuk menampilkan SEMUA UJIAN (diakses dari Sidebar)
        Route::get('daftar-ujian', [UlanganController::class, 'index'])->name('ulangan.index');
        
        // Rute untuk menampilkan Ujian per Mapel (diakses dari menu Mapel)
        Route::get('mapel/{mapel}/ulangan', [UlanganController::class, 'index'])->name('ulangan.mapel_index');

        Route::post('ulangan', [UlanganController::class, 'store'])
            ->name('ulangan.store');

        /* ===== SOAL ===== */
        Route::get('ulangan/{ulangan}/soal', [SoalController::class, 'index'])
            ->name('soal.index');

        Route::post('ulangan/{ulangan}/soal', [SoalController::class, 'store'])
            ->name('soal.store');

        Route::put('ulangan/{ulangan}/soal/{soal}', [SoalController::class, 'update'])
            ->name('soal.update');

        Route::delete('ulangan/{ulangan}/soal/{soal}', [SoalController::class, 'destroy'])
            ->name('soal.destroy');

        /* ===== KOREKSI URAIAN - DINONAKTIFKAN SEMENTARA ===== */
        // Route::get('koreksi', [KoreksiUraianController::class, 'index'])->name('koreksi.index');
        // Route::get('koreksi/{ulangan}/siswa', [KoreksiUraianController::class, 'siswa'])->name('koreksi.siswa');
        // Route::get('koreksi/{ulangan}/siswa/{hasil}', [KoreksiUraianController::class, 'show'])->name('koreksi.show');
        // Route::post('koreksi/{ulangan}/siswa/{hasil}', [KoreksiUraianController::class, 'nilai'])->name('koreksi.nilai');

        /* ===== RIWAYAT ULANGAN (ADMIN) ===== */
        Route::get('riwayat-ulangan', [RiwayatUlanganController::class, 'index'])->name('ulangan.riwayat');
        Route::get('riwayat-ulangan/{ulangan}', [RiwayatUlanganController::class, 'detail'])->name('ulangan.riwayat.detail');

        /* ===== MATERI (ADMIN) ===== */
        Route::resource('materi', AdminMateriController::class);
        Route::put('materi/{materi}/toggle-status', [AdminMateriController::class, 'toggleStatus'])->name('materi.toggle-status');
        
        // 🔄 TAMBAHAN: Route download materi untuk admin
        Route::get('materi/download/{id}', [AdminMateriController::class, 'download'])->name('materi.download');
        /* ===== MANAJEMEN ADMIN ===== */
        Route::resource('admin-management', AdminManagementController::class);
        Route::put('admin-management/{id}/reset-password', [AdminManagementController::class, 'resetPassword'])->name('admin-management.reset-password');
    });

    /*
    |--------------------------------------------------------------------------
    | ================= SISWA =================
    |--------------------------------------------------------------------------
    */
    Route::prefix('siswa')->name('siswa.')->group(function () {

        /* ===== MATERI (SISWA) ===== */
        Route::get('materi', [SiswaMateriController::class, 'index'])->name('materi.index');
        Route::get('materi/{id}', [SiswaMateriController::class, 'show'])->name('materi.show');
        
        // 🔄 TAMBAHAN: Route download materi untuk siswa
        Route::get('materi/download/{id}', [SiswaMateriController::class, 'download'])->name('materi.download');

        /* ===== ULANGAN ===== */
        Route::get('ulangan', [SiswaUlanganController::class, 'index'])
            ->name('ulangan.index');

        Route::get('ulangan/{ulangan}', [SiswaUlanganController::class, 'show'])
            ->name('ulangan.show');

        Route::get('ulangan/{ulangan}/mulai', [SiswaUlanganController::class, 'mulai'])
            ->name('ulangan.mulai');

        Route::post('ulangan/{ulangan}/submit', [SiswaUlanganController::class, 'submit'])
            ->name('ulangan.submit');

        /* ===== RIWAYAT ===== */
        Route::get('riwayat', [RiwayatController::class, 'index'])
            ->name('riwayat.index');

        /* ===== NILAI (OPTIONAL, BISA DIHAPUS NANTI) ===== */
        Route::get('nilai', fn () => view('siswa.nilai.index'))
            ->name('nilai.index');

        /* ===== PROFIL ===== */
        Route::get('profil', fn () => view('siswa.profil.index'))
            ->name('profil.index');
        
        // UPDATE PROFIL (TAMBAHAN)
        Route::put('profil', function (Request $request) {
            $user = auth()->user();
            
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|unique:users,email,' . $user->id,
                'password' => 'nullable|min:4|confirmed',
            ]);
            
            $user->name = $request->name;
            if ($request->filled('email')) {
                $user->email = $request->email;
            }
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();
            
            return redirect()->route('siswa.profil.index')->with('success', 'Profil berhasil diupdate');
        })->name('profil.update');

        // ========== CATAT KECURANGAN ==========
        Route::post('catat-kecurangan', [SiswaUlanganController::class, 'catatKecurangan'])->name('catat-kecurangan');
    });
});

/*
|--------------------------------------------------------------------------
| DASHBOARD LAMA (JANGAN DIHAPUS)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('dashboard')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('pegawai', PegawaiController::class);
    Route::resource('kehadiran', KehadiranController::class);
    Route::resource('pengajuan', PengajuanController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::resource('barang', BarangController::class);

    Route::post('logout', [AuthController::class, 'logout'])
        ->name('logout');
});