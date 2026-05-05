@extends('layouts.admin')

@section('title', 'Materi Belajar')

@section('content')

<div class="materi-siswa">
    {{-- HEADER SECTION --}}
    <div class="simple-header">
        <div class="simple-title">
            <h3>📚 Materi Belajar</h3>
            <p>Pelajari materi dengan mudah, lengkap dengan file pendukung</p>
        </div>
    </div>

    {{-- GRID CARD --}}
    <div class="cards-grid">
        @forelse($materis as $materi)
            <div class="materi-card">
                <div class="card-gradient" style="background: {{ $materi->file ? 'linear-gradient(90deg, #22c55e, #16a34a)' : ($materi->link_video ? 'linear-gradient(90deg, #f59e0b, #d97706)' : 'linear-gradient(90deg, #0EA5E9, #3B82F6)') }};"></div>
                
                <div class="card-body-custom">
                    <div class="card-header-custom">
                        <span class="mapel-badge">
                            <i class="bx bx-folder-open"></i> {{ $materi->mapel->nama_mapel ?? 'Mata Pelajaran' }}
                        </span>
                        <div class="badge-group">
                            @if($materi->file)
                                <span class="badge-file">
                                    <i class="bx bx-file"></i> PDF
                                </span>
                            @endif
                            @if($materi->link_video)
                                <span class="badge-video">
                                    <i class="bx bx-video"></i> Video
                                </span>
                            @endif
                        </div>
                    </div>

                    <h5 class="card-title">{{ $materi->judul }}</h5>
                    
                    <p class="card-desc">
                        {{ Str::limit(strip_tags($materi->deskripsi ?: $materi->konten), 100) }}
                    </p>

                    <div class="card-info">
                        <div class="info-item">
                            <i class="bx bx-calendar"></i>
                            <span>{{ $materi->created_at ? $materi->created_at->format('d M Y') : '-' }}</span>
                        </div>
                        <div class="info-item">
                            <i class="bx bx-book-content"></i>
                            <span>{{ Str::wordCount(strip_tags($materi->konten)) }} Kata</span>
                        </div>
                    </div>

                    <div class="card-action">
                        <button type="button" class="btn-learn" data-bs-toggle="modal" data-bs-target="#modalDetailMateri" 
                            data-id="{{ $materi->id }}"
                            data-judul="{{ $materi->judul }}"
                            data-mapel="{{ $materi->mapel->nama_mapel ?? '-' }}"
                            data-kelompok="{{ $materi->mapel->kelompok_mapel ?? '-' }}"
                            data-deskripsi="{{ $materi->deskripsi ?: '-' }}"
                            data-link_video="{{ $materi->link_video }}"
                            data-file="{{ $materi->file }}"
                            data-created="{{ $materi->created_at ? $materi->created_at->format('d M Y') : '-' }}">
                            <span>Lihat Materi</span>
                            <i class="bx bx-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bx bx-folder-open"></i>
                </div>
                <h6>Belum Ada Materi</h6>
                <p>Materi belajar akan segera ditambahkan oleh guru. Silakan cek kembali nanti.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- ================= MODAL DETAIL MATERI ================= --}}
<div class="modal fade" id="modalDetailMateri" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content modal-premium">
            <div class="modal-header modal-premium-header">
                <div>
                    <h5 class="modal-title fw-bold" id="modalJudul">Detail Materi</h5>
                    <p class="modal-subtitle mb-0" id="modalMapel">Mata Pelajaran</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body modal-premium-body">
                {{-- INFO MATERI --}}
                <div class="info-section">
                    <div class="info-row">
                        <div class="info-label">Judul Materi</div>
                        <div class="info-value" id="modalJudulValue">-</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Mata Pelajaran</div>
                        <div class="info-value" id="modalMapelValue">-</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Kelompok</div>
                        <div class="info-value" id="modalKelompokValue">-</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Deskripsi</div>
                        <div class="info-value" id="modalDeskripsiValue">-</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Tanggal Dibuat</div>
                        <div class="info-value" id="modalCreatedValue">-</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Link Video</div>
                        <div class="info-value" id="modalLinkVideo">-</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">File Materi</div>
                        <div class="info-value" id="modalFileInfo">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer modal-premium-footer">
                <button type="button" class="btn-footer-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<style>
    /* ========== MATERI SISWA STYLE ========== */
    .materi-siswa {
        padding: 0;
    }

    .simple-header {
        margin-bottom: 28px;
    }

    .simple-title h3 {
        font-size: 22px;
        font-weight: 700;
        margin: 0 0 6px 0;
        color: #1e293b;
    }

    .simple-title p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    /* Cards Grid */
    .cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 24px;
    }

    .materi-card {
        background: white;
        border: 1px solid #eef2ff;
        border-radius: 24px;
        overflow: hidden;
        transition: all 0.35s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .materi-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.12);
        border-color: #0EA5E9;
    }

    .card-gradient {
        height: 5px;
        width: 100%;
    }

    .card-body-custom {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .card-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        flex-wrap: wrap;
        gap: 8px;
    }

    .mapel-badge {
        background: #E0F2FE;
        color: #0284C7;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .badge-group {
        display: flex;
        gap: 6px;
    }

    .badge-file {
        background: #dcfce7;
        color: #16a34a;
        padding: 4px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .badge-video {
        background: #fef3c7;
        color: #d97706;
        padding: 4px 10px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .card-title {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 10px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .card-desc {
        font-size: 13px;
        color: #64748b;
        line-height: 1.55;
        margin-bottom: 16px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex: 1;
    }

    .card-info {
        display: flex;
        gap: 16px;
        margin-bottom: 18px;
        padding-top: 10px;
        border-top: 1px solid #f1f5f9;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        color: #94a3b8;
    }

    .info-item i {
        font-size: 14px;
        color: #0EA5E9;
    }

    .card-action {
        margin-top: auto;
    }

    .btn-learn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 10px 16px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        color: #1e293b;
        transition: all 0.25s;
        width: 100%;
        cursor: pointer;
    }

    .btn-learn span {
        flex: 1;
    }

    .btn-learn i {
        transition: transform 0.25s;
    }

    .btn-learn:hover {
        background: #0EA5E9;
        border-color: #0EA5E9;
        color: white;
    }

    .btn-learn:hover i {
        transform: translateX(5px);
    }

    /* Empty State */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 70px 20px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 28px;
    }

    .empty-icon i {
        font-size: 80px;
        color: #cbd5e1;
        margin-bottom: 20px;
        display: block;
    }

    .empty-state h6 {
        font-size: 18px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 8px;
    }

    .empty-state p {
        font-size: 13px;
        color: #94a3b8;
        margin-bottom: 0;
    }

    /* ========== MODAL PREMIUM ========== */
    .modal-premium {
        border-radius: 20px;
        border: none;
        overflow: hidden;
    }

    .modal-premium-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-premium-header .modal-title {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .modal-premium-header .modal-subtitle {
        font-size: 12px;
        color: #64748b;
    }

    .modal-premium-header .btn-close {
        background: rgba(0,0,0,0.1);
        border-radius: 50%;
        padding: 8px;
        opacity: 0.8;
    }

    .modal-premium-header .btn-close:hover {
        opacity: 1;
        background: rgba(0,0,0,0.15);
    }

    .modal-premium-body {
        padding: 24px;
        max-height: 60vh;
        overflow-y: auto;
    }

    /* Info Section */
    .info-section {
        margin-bottom: 0;
    }

    .info-row {
        display: flex;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        width: 120px;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        flex-shrink: 0;
    }

    .info-value {
        flex: 1;
        font-size: 13px;
        color: #1e293b;
        word-break: break-word;
    }

    .video-link {
        color: #0EA5E9;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        word-break: break-all;
    }

    .video-link:hover {
        text-decoration: underline;
        color: #0284C7;
    }

    .file-link {
        color: #0EA5E9;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .file-link:hover {
        text-decoration: underline;
        color: #0284C7;
    }

    /* Modal Footer */
    .modal-premium-footer {
        padding: 16px 24px;
        border-top: 1px solid #e2e8f0;
        background: #fafcff;
    }

    .btn-footer-secondary {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 8px 24px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        color: #475569;
        transition: all 0.2s;
    }

    .btn-footer-secondary:hover {
        background: #e2e8f0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .cards-grid {
            grid-template-columns: 1fr;
        }
        .simple-title h3 {
            font-size: 20px;
        }
        .card-header-custom {
            flex-direction: column;
            align-items: flex-start;
        }
        .info-row {
            flex-direction: column;
            gap: 6px;
        }
        .info-label {
            width: 100%;
        }
        .modal-premium-body {
            padding: 20px;
        }
        .modal-dialog {
            margin: 10px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const detailButtons = document.querySelectorAll('.btn-learn');
    
    detailButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Ambil data dari atribut data-*
            const id = this.dataset.id;
            const judul = this.dataset.judul;
            const mapel = this.dataset.mapel;
            const kelompok = this.dataset.kelompok;
            const deskripsi = this.dataset.deskripsi;
            const linkVideo = this.dataset.link_video;
            const file = this.dataset.file;
            const created = this.dataset.created;
            
            // Set modal values
            document.getElementById('modalJudul').innerText = 'Detail Materi';
            document.getElementById('modalMapel').innerText = mapel;
            document.getElementById('modalJudulValue').innerText = judul;
            document.getElementById('modalMapelValue').innerText = mapel;
            document.getElementById('modalKelompokValue').innerText = kelompok;
            document.getElementById('modalDeskripsiValue').innerHTML = deskripsi !== '-' ? deskripsi : '<span class="text-muted">-</span>';
            document.getElementById('modalCreatedValue').innerText = created;
            
            // Handle link video
            const linkVideoCell = document.getElementById('modalLinkVideo');
            if (linkVideo && linkVideo !== '' && linkVideo !== 'null') {
                linkVideoCell.innerHTML = `<a href="${linkVideo}" target="_blank" class="video-link"><i class="bx bx-link-external"></i> ${linkVideo.length > 50 ? linkVideo.substring(0, 50) + '...' : linkVideo}</a>`;
            } else {
                linkVideoCell.innerHTML = '<span class="text-muted">-</span>';
            }
            
            // 🔄 PERBAIKAN: Handle file dengan route download menggunakan id yang benar
            const fileCell = document.getElementById('modalFileInfo');
            if (file && file !== '' && file !== 'null') {
                const fileName = file.split('/').pop();
                // Gunakan route download dengan parameter id yang benar
                const downloadUrl = "{{ route('siswa.materi.download', ':id') }}".replace(':id', id);
                fileCell.innerHTML = `<a href="${downloadUrl}" class="file-link" download><i class="bx bx-download"></i> ${fileName}</a>`;
            } else {
                fileCell.innerHTML = '<span class="text-muted">-</span>';
            }
        });
    });
});
</script>

@endsection