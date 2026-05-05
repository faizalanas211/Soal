@extends('layouts.admin')

@section('title', 'Riwayat Ulangan')

@section('content')

<div class="riwayat-container">
    {{-- HEADER --}}
    <div class="simple-header">
        <div class="simple-title">
            <h3>Riwayat Ulangan</h3>
            <p>Daftar ulangan yang sudah kamu kerjakan beserta nilai</p>
        </div>
    </div>

    {{-- STATS CARD --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-value">{{ $riwayats->count() }}</div>
            <div class="stat-label">Total Ulangan</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $riwayats->avg('nilai') ? round($riwayats->avg('nilai')) : 0 }}</div>
            <div class="stat-label">Rata-rata Nilai</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $riwayats->where('nilai', '>=', 75)->count() }}</div>
            <div class="stat-label">Lulus</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $riwayats->where('nilai', '<', 75)->count() }}</div>
            <div class="stat-label">Tidak Lulus</div>
        </div>
    </div>

    {{-- GRID CARD --}}
    <div class="cards-grid">
        @forelse($riwayats as $riwayat)
            @php
                // Cek apakah ulangan ini punya soal uraian
                $hasUraian = $riwayat->ulangan->soal->contains('tipe', 'uraian');
                // Nilai sementara (PG) vs nilai final
                $isNilaiFinal = !$hasUraian;
                $showNilai = $isNilaiFinal && $riwayat->nilai > 0;
                $menungguKoreksi = $hasUraian;
            @endphp
            <div class="riwayat-card">
                <div class="card-header-riwayat">
                    <span class="mapel-badge">{{ $riwayat->ulangan->mapel->nama_mapel ?? 'Mata Pelajaran' }}</span>
                    <span class="tanggal-badge">
                        <i class="bx bx-calendar"></i> {{ $riwayat->created_at->format('d M Y') }}
                    </span>
                </div>
                <div class="card-body-riwayat">
                    <h5 class="card-title">{{ $riwayat->ulangan->judul }}</h5>
                    <div class="card-stats">
                        <div class="stat-item">
                            <i class="bx bx-task"></i>
                            <span>{{ $riwayat->ulangan->soal->count() }} Soal</span>
                        </div>
                        <div class="stat-item">
                            <i class="bx bx-time"></i>
                            <span>{{ $riwayat->ulangan->durasi }} Menit</span>
                        </div>
                        <div class="stat-item">
                            @if($hasUraian)
                                <i class="bx bx-edit-alt"></i>
                                <span>Ada Uraian</span>
                            @else
                                <i class="bx bx-check-circle"></i>
                                <span>PG Only</span>
                            @endif
                        </div>
                    </div>

                    <div class="nilai-card">
                        @if($menungguKoreksi)
                            <div class="nilai-waiting">
                                <i class="bx bx-time-five"></i>
                                <div class="waiting-text">Menunggu Koreksi</div>
                                <div class="waiting-subtext">Nilai akan muncul setelah dikoreksi guru</div>
                            </div>
                        @elseif($showNilai)
                            <div class="nilai-value {{ $riwayat->nilai >= 75 ? 'nilai-lulus' : 'nilai-gagal' }}">
                                {{ $riwayat->nilai }}
                            </div>
                            <div class="nilai-status">
                                {{ $riwayat->nilai >= 75 ? '✓ Lulus' : '✗ Tidak Lulus' }}
                            </div>
                        @else
                            <div class="nilai-completed">
                                <i class="bx bx-check-shield"></i>
                                <div class="completed-text">Selesai</div>
                                <div class="completed-subtext">Ulangan telah diselesaikan</div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="card-footer-riwayat">
                    @if($showNilai)
                        <div class="progress-bar-custom">
                            <div class="progress-fill" style="width: {{ $riwayat->nilai }}%; background: {{ $riwayat->nilai >= 75 ? '#22c55e' : '#ef4444' }};"></div>
                        </div>
                    @elseif($menungguKoreksi)
                        <div class="status-warning">
                            <i class="bx bx-loader-alt"></i> Menunggu Koreksi Guru
                        </div>
                    @else
                        <div class="status-success">
                            <i class="bx bx-check-circle"></i> Selesai Dikerjakan
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="bx bx-folder-open"></i>
                <h6>Belum Ada Riwayat Ulangan</h6>
                <p>Kamu belum mengerjakan ulangan apapun. Yuk kerjakan ulangan yang tersedia!</p>
                <a href="{{ route('siswa.ulangan.index') }}" class="btn-primary-custom">
                    <i class="bx bx-edit-alt"></i> Lihat Daftar Ulangan
                </a>
            </div>
        @endforelse
    </div>
</div>

<style>
    /* ========== RIWAYAT CONTAINER ========== */
    .riwayat-container {
        padding: 0;
    }

    /* Header */
    .simple-header {
        margin-bottom: 24px;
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

    /* Stats Row */
    .stats-row {
        display: flex;
        gap: 16px;
        margin-bottom: 28px;
        flex-wrap: wrap;
    }

    .stat-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 20px;
        min-width: 120px;
        text-align: center;
        flex: 1;
        transition: all 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #0EA5E9;
    }

    .stat-label {
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
    }

    /* Cards Grid */
    .cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 24px;
    }

    /* Riwayat Card */
    .riwayat-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .riwayat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.08);
    }

    .card-header-riwayat {
        padding: 16px 18px 8px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .mapel-badge {
        background: #E0F2FE;
        color: #0284C7;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .tanggal-badge {
        font-size: 11px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .card-body-riwayat {
        padding: 0 18px 16px 18px;
    }

    .card-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 12px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.4;
    }

    .card-stats {
        display: flex;
        gap: 16px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: #475569;
    }

    .stat-item i {
        color: #0EA5E9;
        font-size: 14px;
    }

    /* Nilai Card */
    .nilai-card {
        background: #f8fafc;
        border-radius: 14px;
        padding: 14px;
        text-align: center;
    }

    .nilai-value {
        font-size: 32px;
        font-weight: 800;
    }

    .nilai-lulus {
        color: #16a34a;
    }

    .nilai-gagal {
        color: #dc2626;
    }

    .nilai-status {
        font-size: 12px;
        font-weight: 600;
        margin-top: 4px;
    }

    /* Waiting State */
    .nilai-waiting {
        text-align: center;
        padding: 8px 0;
    }

    .nilai-waiting i {
        font-size: 32px;
        color: #f59e0b;
        margin-bottom: 8px;
        display: block;
    }

    .waiting-text {
        font-size: 14px;
        font-weight: 700;
        color: #d97706;
    }

    .waiting-subtext {
        font-size: 10px;
        color: #94a3b8;
        margin-top: 4px;
    }

    /* Completed State (tanpa nilai) */
    .nilai-completed {
        text-align: center;
        padding: 8px 0;
    }

    .nilai-completed i {
        font-size: 32px;
        color: #22c55e;
        margin-bottom: 8px;
        display: block;
    }

    .completed-text {
        font-size: 14px;
        font-weight: 700;
        color: #16a34a;
    }

    .completed-subtext {
        font-size: 10px;
        color: #94a3b8;
        margin-top: 4px;
    }

    /* Card Footer */
    .card-footer-riwayat {
        padding: 0 18px 18px 18px;
    }

    .progress-bar-custom {
        height: 6px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
    }

    .status-warning {
        background: #fef3c7;
        padding: 10px;
        border-radius: 10px;
        text-align: center;
        font-size: 11px;
        font-weight: 600;
        color: #d97706;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .status-success {
        background: #dcfce7;
        padding: 10px;
        border-radius: 10px;
        text-align: center;
        font-size: 11px;
        font-weight: 600;
        color: #16a34a;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    /* Empty State */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
    }

    .empty-state i {
        font-size: 64px;
        color: #cbd5e1;
        margin-bottom: 16px;
        display: block;
    }

    .empty-state h6 {
        font-size: 16px;
        color: #475569;
        margin-bottom: 8px;
    }

    .empty-state p {
        font-size: 13px;
        color: #94a3b8;
        margin-bottom: 20px;
    }

    .btn-primary-custom {
        background: #0EA5E9;
        color: white;
        padding: 10px 24px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .btn-primary-custom:hover {
        background: #0284C7;
        color: white;
        transform: translateY(-2px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stats-row {
            gap: 12px;
        }
        .stat-card {
            padding: 12px 16px;
            min-width: 100px;
        }
        .stat-value {
            font-size: 22px;
        }
        .cards-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@endsection