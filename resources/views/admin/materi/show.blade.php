@extends('layouts.admin')

@section('title', $materi->judul)

@section('content')

<div class="materi-show">
    <div class="simple-header">
        <div class="simple-title">
            <h3>Detail Materi</h3>
            <p>Lihat informasi lengkap materi belajar</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.materi.edit', $materi->id) }}" class="simple-btn-warning">
                <i class="bx bx-edit-alt"></i> Edit
            </a>
            <a href="{{ route('admin.materi.index') }}" class="simple-btn-outline">
                <i class="bx bx-arrow-back"></i> Kembali
            </a>
        </div>
    </div>

    <div class="premium-card">
        <div class="premium-card-body">
            {{-- INFO MATERI --}}
            <div class="info-section">
                <div class="info-row">
                    <div class="info-label">Judul Materi</div>
                    <div class="info-value">{{ $materi->judul }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Mata Pelajaran</div>
                    <div class="info-value">{{ $materi->mapel->nama_mapel ?? '-' }} ({{ $materi->mapel->kelompok_mapel ?? '-' }})</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Deskripsi</div>
                    <div class="info-value">{{ $materi->deskripsi ?: '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Urutan</div>
                    <div class="info-value">{{ $materi->urutan }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="status-badge {{ $materi->is_active ? 'status-active' : 'status-inactive' }}">
                            {{ $materi->is_active ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Link Video</div>
                    <div class="info-value">
                        @if($materi->link_video)
                            <a href="{{ $materi->link_video }}" target="_blank" class="video-link">
                                <i class="bx bx-link"></i> {{ $materi->link_video }}
                            </a>
                        @else
                            -
                        @endif
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">File Materi</div>
                    <div class="info-value">
                        @if($materi->file)
                            {{-- 🔄 PERBAIKAN: Gunakan route download, bukan storage langsung --}}
                            <a href="{{ route('admin.materi.download', $materi->id) }}" class="file-link" download>
                                <i class="bx bx-download"></i> {{ basename($materi->file) }}
                            </a>
                        @else
                            -
                        @endif
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Dibuat Pada</div>
                    <div class="info-value">{{ $materi->created_at ? $materi->created_at->format('d M Y H:i') : '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Terakhir Update</div>
                    <div class="info-value">{{ $materi->updated_at ? $materi->updated_at->format('d M Y H:i') : '-' }}</div>
                </div>
            </div>

            {{-- KONTEN MATERI --}}
            <div class="konten-section">
                <h5 class="section-title">
                    <i class="bx bx-book-content"></i> Konten Materi
                </h5>
                <div class="konten-content">
                    {!! $materi->konten !!}
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .materi-show {
        padding: 0;
    }

    .simple-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
        flex-wrap: wrap;
        gap: 16px;
    }

    .simple-title h3 {
        font-size: 20px;
        font-weight: 600;
        margin: 0 0 4px 0;
        color: #1e293b;
    }

    .simple-title p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .header-actions {
        display: flex;
        gap: 12px;
    }

    .simple-btn-warning {
        background: #f59e0b;
        color: white;
        padding: 8px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .simple-btn-warning:hover {
        background: #d97706;
        transform: translateY(-1px);
        color: white;
    }

    .simple-btn-outline {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 8px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .simple-btn-outline:hover {
        background: #e2e8f0;
    }

    .premium-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
    }

    .premium-card-body {
        padding: 24px;
    }

    .info-section {
        margin-bottom: 32px;
    }

    .info-row {
        display: flex;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .info-label {
        width: 140px;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        flex-shrink: 0;
    }

    .info-value {
        flex: 1;
        font-size: 13px;
        color: #1e293b;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-active {
        background: #dcfce7;
        color: #16a34a;
    }

    .status-inactive {
        background: #fee2e2;
        color: #dc2626;
    }

    .video-link, .file-link {
        color: #0EA5E9;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .video-link:hover, .file-link:hover {
        text-decoration: underline;
        color: #0284C7;
    }

    .konten-section {
        border-top: 1px solid #eef2ff;
        padding-top: 24px;
    }

    .section-title {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title i {
        color: #0EA5E9;
        font-size: 18px;
    }

    .konten-content {
        font-size: 14px;
        line-height: 1.7;
        color: #334155;
    }

    .konten-content img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
    }

    @media (max-width: 768px) {
        .simple-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .header-actions {
            width: 100%;
            flex-direction: column;
        }
        .header-actions a {
            text-align: center;
            justify-content: center;
        }
        .info-row {
            flex-direction: column;
            gap: 6px;
        }
        .info-label {
            width: 100%;
        }
    }
</style>

@endsection