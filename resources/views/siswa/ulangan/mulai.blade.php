@extends('layouts.admin')

@section('title', 'Pengerjaan Ulangan - ' . $ulangan->judul)

@section('content')

<style>
    /* ========== SEMBUNYIKAN SIDEBAR SAAT UJIAN ========== */
    .layout-menu,
    .sidebar-profile,
    .app-brand,
    .layout-navbar,
    .menu-header,
    .logout-btn,
    .simple-header {
        display: none !important;
    }
    
    /* Full width content */
    .layout-wrapper,
    .layout-container,
    .exam-container {
        margin-left: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        padding: 10px !important;
    }
    
    /* Hapus padding bodi */
    body {
        margin: 0;
        padding: 0;
        background: #f0f2f5;
    }
    
    /* Untuk memastikan konten full */
    .layout-wrapper .layout-container,
    .layout-wrapper .content-wrapper {
        margin-left: 0 !important;
        padding: 0 !important;
    }
    
    /* Peringatan Banner */
    .warning-banner {
        background: #fef3c7;
        border-left: 4px solid #f59e0b;
        padding: 14px 20px;
        margin-bottom: 20px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 13px;
        color: #92400e;
    }
    
    .warning-banner i {
        font-size: 24px;
        color: #f59e0b;
    }
    
    .warning-banner strong {
        font-weight: 700;
    }

    /* Sembunyikan tombol next saat di soal terakhir */
    .next-btn.hidden {
        display: none;
    }
</style>

<div class="exam-container">
    {{-- PERINGATAN DI AWAL UJIAN --}}
    <div class="warning-banner">
        <i class="bx bx-error-circle"></i>
        <div>
            <strong>⚠️ PERHATIAN!</strong> Ujian ini diawasi secara digital.<br>
            Jika Anda <strong>keluar dari halaman ujian</strong> (pindah tab/buka aplikasi lain), 
            ujian akan <strong>OTOMATIS SELESAI</strong> dan nilai Anda akan dihitung berdasarkan jawaban yang sudah diisi.<br>
            <strong>Kecurangan akan dicatat dan dilaporkan kepada guru.</strong>
        </div>
    </div>

    {{-- HEADER UJIAN --}}
    <div class="exam-header">
        <div class="exam-info">
            <h2>{{ $ulangan->judul }}</h2>
            <div class="exam-meta">
                <span class="meta-item">
                    <i class="bx bx-folder-open"></i> {{ $ulangan->mapel->nama_mapel ?? '-' }}
                </span>
                <span class="meta-item">
                    <i class="bx bx-time"></i> {{ $ulangan->durasi }} Menit
                </span>
                <span class="meta-item">
                    <i class="bx bx-task"></i> {{ $soals->count() }} Soal
                </span>
            </div>
        </div>
        <div class="timer-box" id="timerBox">
            <div class="timer-label">Sisa Waktu</div>
            <div class="timer-value" id="timer">00:00:00</div>
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="exam-main">
        {{-- SIDEBAR SOAL (Navigasi) --}}
        <div class="exam-sidebar">
            <div class="sidebar-title">
                <i class="bx bx-grid-alt"></i> Daftar Soal
            </div>
            <div class="soal-nav" id="soalNav">
                @foreach($soals as $index => $soal)
                    <button type="button"
                            class="nav-soal-btn {{ $index == 0 ? 'active' : '' }}"
                            data-soal="{{ $index }}">
                        {{ $index + 1 }}
                    </button>
                @endforeach
            </div>
            <div class="nav-legend">
                <div class="legend-item"><span class="legend-color answered"></span> Terjawab</div>
                <div class="legend-item"><span class="legend-color marked"></span> Ragu-ragu</div>
                <div class="legend-item"><span class="legend-color unanswered"></span> Belum Dijawab</div>
            </div>
        </div>

        {{-- AREA SOAL --}}
        <div class="exam-content">
            <form method="POST" action="{{ route('siswa.ulangan.submit', $ulangan->id) }}" id="examForm">
                @csrf

                @foreach($soals as $index => $soal)
                    <div class="soal-item {{ $index == 0 ? 'active' : '' }}" data-soal="{{ $index }}">
                        <div class="soal-header">
                            <span class="soal-number">Soal {{ $index + 1 }}</span>
                            <div class="soal-actions">
                                <button type="button" class="ragu-btn" data-soal-id="{{ $soal->id }}">
                                    <i class="bx bx-flag"></i> Ragu-ragu
                                </button>
                            </div>
                        </div>

                        <div class="soal-pertanyaan">
                            <p>{{ $soal->pertanyaan }}</p>
                        </div>

                        {{-- PILIHAN GANDA DENGAN OPSI TETAP URUT A, B, C, D --}}
                        @if($soal->tipe === 'pg')
                            <div class="soal-opsi">
                                @foreach($soal->opsi()->orderBy('opsi')->get() as $opsi)
                                    <label class="opsi-item">
                                        <input type="radio"
                                               name="jawaban[{{ $soal->id }}]"
                                               value="{{ $opsi->opsi }}"
                                               class="opsi-radio"
                                               data-soal-id="{{ $soal->id }}">
                                        <span class="opsi-huruf">{{ $opsi->opsi }}</span>
                                        <span class="opsi-teks">{{ $opsi->teks }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @endif

                        {{-- URAIAN --}}
                        @if($soal->tipe === 'uraian')
                            <div class="soal-uraian">
                                <textarea name="jawaban[{{ $soal->id }}]"
                                          class="uraian-textarea"
                                          rows="6"
                                          placeholder="Tulis jawaban kamu di sini..."
                                          data-soal-id="{{ $soal->id }}"></textarea>
                            </div>
                        @endif
                    </div>
                @endforeach

                {{-- NAVIGASI BUTTON --}}
                <div class="nav-buttons">
                    <button type="button" class="nav-btn prev-btn" id="prevBtn">
                        <i class="bx bx-chevron-left"></i> Sebelumnya
                    </button>
                    <button type="button" class="nav-btn next-btn" id="nextBtn">
                        Selanjutnya <i class="bx bx-chevron-right"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- FOOTER SUBMIT --}}
    <div class="exam-footer">
        <button type="button" class="btn-submit" id="submitBtn">
            <i class="bx bx-check-circle"></i> Selesai Ulangan
        </button>
    </div>
</div>

{{-- MODAL KONFIRMASI SUBMIT --}}
<div class="modal fade" id="submitModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content submit-modal">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Selesai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bx bx-question-mark" style="font-size: 64px; color: #f59e0b;"></i>
                <h6 class="mt-3">Apakah kamu yakin ingin mengakhiri ujian?</h6>
                <p class="text-muted">Pastikan semua jawaban sudah diisi. Jawaban yang sudah disimpan tidak dapat diubah lagi.</p>
                
                <div class="submit-summary mt-3">
                    <div class="summary-item">
                        <span class="summary-label">Total Soal:</span>
                        <span class="summary-value">{{ $soals->count() }}</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Terjawab:</span>
                        <span class="summary-value" id="summaryAnswered">0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Ragu-ragu:</span>
                        <span class="summary-value" id="summaryMarked">0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Belum Dijawab:</span>
                        <span class="summary-value" id="summaryUnanswered">0</span>
                    </div>
                </div>

                <div id="submitWarning" style="display: none; background: #fef3c7; border-left: 3px solid #f59e0b; padding: 12px; border-radius: 8px; margin-top: 16px; text-align: left;">
                    <i class="bx bx-info-circle" style="color: #d97706; margin-right: 8px;"></i>
                    <span style="font-size: 13px; color: #92400e;"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary-modal" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn-submit-modal" id="confirmSubmit">Selesai</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL PERINGATAN 5 MENIT (CUSTOM, TIDAK MEMICU BLUR/FOCUS) --}}
<div class="modal fade" id="warningTimeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content warning-modal">
            <div class="modal-body text-center">
                <i class="bx bx-time" style="font-size: 48px; color: #f59e0b;"></i>
                <h5 class="mt-3">⚠️ Peringatan Waktu!</h5>
                <p class="mb-0">Waktu tersisa <strong>5 menit</strong> lagi.<br>Segera selesaikan soal yang masih kosong atau diragukan.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn-warning-close" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>

<style>
    /* ========== EXAM CONTAINER ========== */
    .exam-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
    }

    /* ========== HEADER ========== */
    .exam-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: white;
        border-radius: 20px;
        padding: 20px 28px;
        margin-bottom: 24px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        flex-wrap: wrap;
        gap: 16px;
    }

    .exam-info h2 {
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .exam-meta {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .meta-item {
        font-size: 13px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .meta-item i {
        color: #0EA5E9;
        font-size: 16px;
    }

    .timer-box {
        background: linear-gradient(135deg, #0EA5E9, #3B82F6);
        border-radius: 16px;
        padding: 12px 24px;
        text-align: center;
        min-width: 150px;
        transition: all 0.3s ease;
    }

    .timer-box.warning {
        background: #ef4444;
        animation: pulse 1s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.02); opacity: 0.9; }
        100% { transform: scale(1); opacity: 1; }
    }

    .timer-label {
        font-size: 11px;
        color: rgba(255,255,255,0.8);
        letter-spacing: 1px;
    }

    .timer-value {
        font-size: 28px;
        font-weight: 700;
        color: white;
        font-family: monospace;
    }

    /* ========== MAIN LAYOUT ========== */
    .exam-main {
        display: flex;
        gap: 24px;
        flex-wrap: wrap;
    }

    /* ========== SIDEBAR ========== */
    .exam-sidebar {
        width: 280px;
        background: white;
        border-radius: 20px;
        padding: 20px;
        border: 1px solid #e2e8f0;
        height: fit-content;
        position: sticky;
        top: 20px;
    }

    .sidebar-title {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid #eef2ff;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .sidebar-title i {
        color: #0EA5E9;
    }

    .soal-nav {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        margin-bottom: 20px;
    }

    .nav-soal-btn {
        width: 100%;
        aspect-ratio: 1 / 1;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s;
    }

    .nav-soal-btn:hover {
        background: #e2e8f0;
    }

    .nav-soal-btn.active {
        background: linear-gradient(135deg, #0EA5E9, #3B82F6);
        border-color: #0EA5E9;
        color: white;
    }

    .nav-soal-btn.answered {
        background: #22c55e;
        border-color: #22c55e;
        color: white;
    }

    .nav-soal-btn.marked {
        background: #f59e0b;
        border-color: #f59e0b;
        color: white;
    }

    .nav-legend {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding-top: 16px;
        border-top: 1px solid #eef2ff;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 11px;
        color: #64748b;
    }

    .legend-color {
        width: 16px;
        height: 16px;
        border-radius: 4px;
    }

    .legend-color.answered { background: #22c55e; }
    .legend-color.marked { background: #f59e0b; }
    .legend-color.unanswered { background: #f8fafc; border: 1px solid #e2e8f0; }

    /* ========== EXAM CONTENT ========== */
    .exam-content {
        flex: 1;
        min-width: 300px;
    }

    .soal-item {
        display: none;
        background: white;
        border-radius: 20px;
        padding: 28px;
        border: 1px solid #e2e8f0;
        margin-bottom: 20px;
    }

    .soal-item.active {
        display: block;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .soal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eef2ff;
    }

    .soal-number {
        font-size: 14px;
        font-weight: 700;
        background: #E0F2FE;
        color: #0284C7;
        padding: 6px 16px;
        border-radius: 20px;
    }

    .ragu-btn {
        background: none;
        border: 1px solid #e2e8f0;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s;
    }

    .ragu-btn.active {
        background: #fef3c7;
        border-color: #f59e0b;
        color: #d97706;
    }

    .soal-pertanyaan {
        font-size: 16px;
        line-height: 1.6;
        color: #1e293b;
        margin-bottom: 24px;
    }

    /* Opsi Pilihan Ganda */
    .soal-opsi {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .opsi-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .opsi-item:hover {
        background: #f1f5f9;
    }

    .opsi-radio {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #0EA5E9;
    }

    .opsi-huruf {
        font-weight: 700;
        color: #0EA5E9;
        min-width: 28px;
    }

    .opsi-teks {
        flex: 1;
        color: #334155;
    }

    /* Uraian */
    .uraian-textarea {
        width: 100%;
        padding: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 14px;
        resize: vertical;
        transition: all 0.2s;
    }

    .uraian-textarea:focus {
        outline: none;
        border-color: #0EA5E9;
        box-shadow: 0 0 0 3px rgba(14,165,233,0.1);
    }

    /* Navigasi Buttons */
    .nav-buttons {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        margin-top: 20px;
    }

    .nav-btn {
        padding: 12px 24px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
    }

    .prev-btn {
        background: #f1f5f9;
        color: #475569;
    }

    .prev-btn:hover {
        background: #e2e8f0;
    }

    .next-btn {
        background: #0EA5E9;
        color: white;
    }

    .next-btn:hover {
        background: #0284C7;
        transform: translateX(2px);
    }

    .next-btn.hidden {
        display: none;
    }

    /* Footer */
    .exam-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .btn-submit {
        background: #ef4444;
        color: white;
        border: none;
        padding: 12px 32px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-submit:hover {
        background: #dc2626;
        transform: translateY(-2px);
    }

    /* Submit Modal */
    .submit-modal {
        border-radius: 20px;
        border: none;
    }

    .submit-modal .modal-header {
        border-bottom: 1px solid #eef2ff;
        padding: 20px 24px;
    }

    .submit-modal .modal-body {
        padding: 24px;
    }

    .submit-summary {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
    }

    .summary-label {
        font-size: 13px;
        color: #64748b;
    }

    .summary-value {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
    }

    .btn-secondary-modal {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 10px 24px;
        border-radius: 40px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
    }

    .btn-submit-modal {
        background: linear-gradient(135deg, #0EA5E9, #3B82F6);
        border: none;
        padding: 10px 28px;
        border-radius: 40px;
        font-size: 13px;
        font-weight: 600;
        color: white;
        cursor: pointer;
    }

    /* Warning Modal */
    .warning-modal {
        border-radius: 20px;
        border: none;
    }
    .warning-modal .modal-body {
        padding: 30px;
    }
    .warning-modal .btn-warning-close {
        background: #f59e0b;
        border: none;
        padding: 8px 24px;
        border-radius: 40px;
        color: white;
        font-weight: 600;
        transition: all 0.2s;
    }
    .warning-modal .btn-warning-close:hover {
        background: #d97706;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .exam-sidebar {
            width: 100%;
            position: static;
        }
        .exam-header {
            flex-direction: column;
            text-align: center;
        }
        .soal-nav {
            grid-template-columns: repeat(6, 1fr);
        }
    }

    /* Toast Notification */
    .toast-warning {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        background: #ef4444;
        color: white;
        padding: 16px 24px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideInRight 0.5s ease;
    }

    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ========== FULLSCREEN MODE ==========
    function activateFullscreen() {
        const elem = document.documentElement;
        if (elem.requestFullscreen) {
            elem.requestFullscreen();
        }
    }
    
    // Cegah keluar dari fullscreen
    document.addEventListener('fullscreenchange', function() {
        if (!document.fullscreenElement && !window.submitted && !isSubmitting) {
            alert('⚠️ PERINGATAN! Mode fullscreen wajib digunakan selama ujian.');
            activateFullscreen();
        }
    });
    
    activateFullscreen();
    
    // ========== FUNGSI CATAT KECURANGAN (Opsional, jika ada endpoint) ==========
    function catatKecurangan(jenis, keterangan) {
        console.log('Kecurangan terdeteksi:', jenis, keterangan);
    }
    
    // ========== ANTI CURANG - DETEKSI PINDAH TAB & KEMBALI KE TAB ==========
    let sudahPindahTab = false;
    let sudahSubmit = false;
    
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            sudahPindahTab = true;
        } else {
            if (sudahPindahTab && !sudahSubmit && !window.submitted && !isSubmitting) {
                sudahSubmit = true;
                window.submitted = true;
                
                catatKecurangan('pindah_tab', 'Siswa keluar dari halaman ujian dan kembali');
                alert('⚠️ PERINGATAN! Anda terdeteksi berpindah tab. Ujian akan dihentikan!');
                
                clearInterval(timerInterval);
                isSubmitting = true;
                document.getElementById('examForm').submit();
            }
        }
    });
    
    // Deteksi kehilangan fokus window
    let fokusHilang = false;
    window.addEventListener('blur', function() {
        fokusHilang = true;
    });
    
    window.addEventListener('focus', function() {
        if (fokusHilang && !sudahSubmit && !window.submitted && !isSubmitting) {
            sudahSubmit = true;
            window.submitted = true;
            
            catatKecurangan('pindah_aplikasi', 'Siswa keluar dari browser/aplikasi lain');
            alert('⚠️ PERINGATAN! Anda meninggalkan halaman ujian. Ujian akan dihentikan!');
            
            clearInterval(timerInterval);
            isSubmitting = true;
            document.getElementById('examForm').submit();
        }
        fokusHilang = false;
    });
    
    // Mencegah klik kanan
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        catatKecurangan('klik_kanan', 'Siswa mencoba klik kanan');
        alert('Klik kanan tidak diperbolehkan selama ujian!');
        return false;
    });
    
    // Mencegah copy paste
    document.addEventListener('copy', function(e) {
        e.preventDefault();
        catatKecurangan('copy', 'Siswa mencoba copy');
        alert('Copy tidak diperbolehkan selama ujian!');
        return false;
    });
    
    document.addEventListener('paste', function(e) {
        e.preventDefault();
        catatKecurangan('paste', 'Siswa mencoba paste');
        alert('Paste tidak diperbolehkan selama ujian!');
        return false;
    });
    
    // Mencegah shortcut keyboard
    document.addEventListener('keydown', function(e) {
        if (e.key === 'F12') {
            e.preventDefault();
            catatKecurangan('devtools', 'Siswa mencoba membuka F12');
            alert('F12 tidak diperbolehkan selama ujian!');
            return false;
        }
        
        if (e.ctrlKey && e.shiftKey && e.key === 'I') {
            e.preventDefault();
            catatKecurangan('devtools', 'Siswa mencoba membuka Developer Tools');
            alert('Developer tools tidak diperbolehkan selama ujian!');
            return false;
        }
        
        if (e.ctrlKey && e.key === 'u') {
            e.preventDefault();
            catatKecurangan('view_source', 'Siswa mencoba melihat source page');
            alert('View source tidak diperbolehkan selama ujian!');
            return false;
        }
    });
    
    // ========== VARIABLES ==========
    const totalSoal = {{ $soals->count() }};
    let currentSoal = 0;
    const soalItems = document.querySelectorAll('.soal-item');
    const navButtons = document.querySelectorAll('.nav-soal-btn');
    let answeredStatus = new Array(totalSoal).fill(false);
    let markedStatus = new Array(totalSoal).fill(false);
    let timerInterval;
    let timeLeft = {{ $ulangan->durasi }} * 60;
    let warningShown = false;
    let isSubmitting = false;
    window.submitted = false;

    // ========== FUNGSI TOAST ==========
    function showToastWarning() {
        const toast = document.createElement('div');
        toast.className = 'toast-warning';
        toast.innerHTML = `
            <i class="bx bx-time" style="margin-right: 8px; font-size: 18px;"></i>
            <strong style="font-size: 14px;">⚠️ 5 Menit Tersisa!</strong>
            <p style="margin: 4px 0 0; font-size: 12px;">Segera selesaikan soal yang masih kosong</p>
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 5000);
    }

    // ========== PERINGATAN 5 MENIT (PAKAI MODAL, BUKAN ALERT) ==========
    function checkTimerWarning() {
        const fiveMinutesLeft = timeLeft <= 300 && timeLeft > 0 && !warningShown;
        
        if (fiveMinutesLeft) {
            warningShown = true;
            const timerBox = document.getElementById('timerBox');
            if (timerBox) timerBox.classList.add('warning');
            
            // Tampilkan modal custom (tidak memicu blur/focus seperti alert)
            const warningModal = new bootstrap.Modal(document.getElementById('warningTimeModal'));
            warningModal.show();
            
            showToastWarning();
        }
    }

    // ========== TIMER - FIX AUTO SUBMIT ==========
    function updateTimerDisplay() {
        const hours = Math.floor(timeLeft / 3600);
        const minutes = Math.floor((timeLeft % 3600) / 60);
        const seconds = timeLeft % 60;
        const timerElement = document.getElementById('timer');
        if (timerElement) {
            timerElement.textContent = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }
        
        checkTimerWarning();
        
        if (timeLeft <= 0) {
            if (!isSubmitting && !window.submitted) {
                clearInterval(timerInterval);
                isSubmitting = true;
                window.submitted = true;
                alert('⏰ Waktu telah habis! Ujian akan dikumpulkan secara otomatis.');
                document.getElementById('examForm').submit();
            }
            return;
        }
        
        timeLeft--;
    }

    function startTimer() {
        updateTimerDisplay();
        timerInterval = setInterval(updateTimerDisplay, 1000);
    }
    startTimer();

    // ========== MENCEGAH DOUBLE SUBMIT ==========
    const examForm = document.getElementById('examForm');
    examForm.addEventListener('submit', function(e) {
        if (window.submitted) {
            e.preventDefault();
            return false;
        }
        window.submitted = true;
    });

    // ========== NAVIGASI ==========
    const nextBtn = document.getElementById('nextBtn');
    const prevBtn = document.getElementById('prevBtn');
    
    function updateNavButtons() {
        if (currentSoal === totalSoal - 1) {
            nextBtn.classList.add('hidden');
        } else {
            nextBtn.classList.remove('hidden');
        }
    }

    function showSoal(index) {
        soalItems.forEach(item => item.classList.remove('active'));
        navButtons.forEach(btn => btn.classList.remove('active'));
        soalItems[index].classList.add('active');
        navButtons[index].classList.add('active');
        currentSoal = index;
        updateNavButtons();
    }

    function nextSoal() {
        if (currentSoal < totalSoal - 1) showSoal(currentSoal + 1);
    }
    function prevSoal() {
        if (currentSoal > 0) showSoal(currentSoal - 1);
    }

    nextBtn.addEventListener('click', nextSoal);
    prevBtn.addEventListener('click', prevSoal);
    updateNavButtons();

    // ========== CEK JAWABAN ==========
    function updateSoalStatus(soalIndex, soalId) {
        const radioButtons = document.querySelectorAll(`input[name="jawaban[${soalId}]"]`);
        const textarea = document.querySelector(`textarea[name="jawaban[${soalId}]"]`);
        
        if (radioButtons.length > 0) {
            answeredStatus[soalIndex] = Array.from(radioButtons).some(radio => radio.checked);
        } else if (textarea) {
            answeredStatus[soalIndex] = textarea.value.trim() !== '';
        }
        
        updateNavButton(soalIndex);
        updateSubmitSummary();
    }

    function updateNavButton(soalIndex) {
        const btn = navButtons[soalIndex];
        if (markedStatus[soalIndex]) {
            btn.classList.add('marked');
            btn.classList.remove('answered', 'unanswered');
        } else if (answeredStatus[soalIndex]) {
            btn.classList.add('answered');
            btn.classList.remove('marked', 'unanswered');
        } else {
            btn.classList.remove('answered', 'marked');
        }
    }

    function updateSubmitSummary() {
        const answered = answeredStatus.filter(v => v === true).length;
        const marked = markedStatus.filter(v => v === true).length;
        const unanswered = totalSoal - answered;
        
        document.getElementById('summaryAnswered').innerText = answered;
        document.getElementById('summaryMarked').innerText = marked;
        document.getElementById('summaryUnanswered').innerText = unanswered;
        
        const warningElement = document.getElementById('submitWarning');
        if (unanswered > 0) {
            warningElement.style.display = 'flex';
            warningElement.querySelector('span').innerHTML = `⚠️ Terdapat <strong>${unanswered}</strong> soal yang belum dijawab. Apakah tetap ingin mengakhiri ujian?`;
        } else {
            warningElement.style.display = 'none';
        }
    }

    // ========== EVENT LISTENER JAWABAN ==========
    @foreach($soals as $index => $soal)
        @if($soal->tipe === 'pg')
            document.querySelectorAll(`input[name="jawaban[{{ $soal->id }}]"]`).forEach(radio => {
                radio.addEventListener('change', function() {
                    updateSoalStatus({{ $index }}, {{ $soal->id }});
                });
            });
        @else
            const textarea{{ $soal->id }} = document.querySelector(`textarea[name="jawaban[{{ $soal->id }}]"]`);
            if (textarea{{ $soal->id }}) {
                textarea{{ $soal->id }}.addEventListener('input', function() {
                    updateSoalStatus({{ $index }}, {{ $soal->id }});
                });
            }
        @endif
    @endforeach

    // ========== RAGU-RAGU ==========
    document.querySelectorAll('.ragu-btn').forEach((btn) => {
        btn.addEventListener('click', function() {
            markedStatus[currentSoal] = !markedStatus[currentSoal];
            if (markedStatus[currentSoal]) this.classList.add('active');
            else this.classList.remove('active');
            updateNavButton(currentSoal);
            updateSubmitSummary();
        });
    });

    // ========== MODAL SUBMIT ==========
    const submitBtn = document.getElementById('submitBtn');
    const confirmBtn = document.getElementById('confirmSubmit');
    const submitModal = new bootstrap.Modal(document.getElementById('submitModal'));

    submitBtn.addEventListener('click', function() {
        updateSubmitSummary();
        submitModal.show();
    });

    confirmBtn.addEventListener('click', function() {
        clearInterval(timerInterval);
        isSubmitting = true;
        window.submitted = true;
        document.getElementById('examForm').submit();
    });

    updateSubmitSummary();

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowRight') { e.preventDefault(); nextSoal(); }
        else if (e.key === 'ArrowLeft') { e.preventDefault(); prevSoal(); }
    });
});
</script>

@endsection