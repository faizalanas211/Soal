@extends('layouts.admin')

@section('title','Daftar Ulangan')

@section('content')
<div class="siswa-ulangan">
    <div class="simple-header">
        <div class="simple-title">
            <h3>Daftar Ulangan</h3>
            <p>Pilih ulangan yang akan dikerjakan</p>
        </div>
    </div>

    {{-- FILTER CARD --}}
    <div class="filter-card">
        <form action="{{ url()->current() }}" method="GET" class="filter-form">
            <div class="filter-row">
                <div class="filter-group">
                    <label class="filter-label">Mata Pelajaran</label>
                    <select name="mapel" class="simple-select">
                        <option value="">Semua Mata Pelajaran</option>
                        @foreach($all_mapels ?? [] as $m)
                            <option value="{{ $m->id }}" {{ request('mapel') == $m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Tahun Ajaran</label>
                    <select name="tahun" class="simple-select">
                        <option value="">Semua Tahun</option>
                        <option value="2024" {{ request('tahun') == '2024' ? 'selected' : '' }}>2024/2025</option>
                        <option value="2025" {{ request('tahun') == '2025' ? 'selected' : '' }}>2025/2026</option>
                        <option value="2026" {{ request('tahun') == '2026' ? 'selected' : '' }}>2026/2027</option>
                    </select>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="simple-btn-primary">
                        <i class="bx bx-filter-alt"></i> Filter
                    </button>
                    <a href="{{ url()->current() }}" class="simple-btn-outline">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- CARDS ULANGAN --}}
    <div class="cards-grid">
        @forelse ($ulangans as $ulangan)
            <div class="ulangan-card">
                <div class="card-gradient" style="background: linear-gradient(90deg, #0EA5E9, #3B82F6);"></div>
                
                <div class="card-body-custom">
                    <div class="card-header-custom">
                        <span class="jenis-badge {{ $ulangan->jenis == 'pg' ? 'badge-pg' : ($ulangan->jenis == 'uraian' ? 'badge-uraian' : 'badge-campuran') }}">
                            {{ $ulangan->jenis == 'pg' ? 'Pilihan Ganda' : ($ulangan->jenis == 'uraian' ? 'Uraian' : 'Campuran') }}
                        </span>
                        <div class="tahun-badge">
                            <i class="bx bx-calendar"></i> TA {{ $ulangan->tahun_ajaran ?? '2026' }}
                        </div>
                    </div>

                    <h5 class="card-title">{{ $ulangan->judul }}</h5>
                    <p class="card-mapel">
                        <i class="bx bx-folder-open"></i> {{ $ulangan->mapel->nama_mapel ?? 'Mata Pelajaran Umum' }}
                    </p>
                    
                    <div class="card-stats">
                        <div class="stat-item">
                            <i class="bx bx-time-five"></i>
                            <span>{{ $ulangan->durasi }} Menit</span>
                        </div>
                        <div class="stat-item">
                            <i class="bx bx-task"></i>
                            <span>{{ $ulangan->soals_count ?? $ulangan->soal->count() ?? 0 }} Soal</span>
                        </div>
                    </div>

                    <div class="card-action">
                        @if($ulangan->sudah_dikerjakan > 0)
                            <button class="btn-disabled" disabled>
                                <i class="bx bx-check-double"></i> Selesai
                            </button>
                        @else
                            <a href="{{ route('siswa.ulangan.mulai', $ulangan->id) }}" class="btn-primary-custom">
                                <i class="bx bx-play-circle"></i> Mulai Ujian
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="bx bx-search-alt"></i>
                <h6>Tidak ada ulangan yang cocok</h6>
                <p>Silakan coba filter lain atau cek kembali nanti</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    /* ========== SISWA ULANGAN STYLE ========== */
    .siswa-ulangan {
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

    /* Filter Card */
    .filter-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 28px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }

    .filter-form {
        width: 100%;
    }

    .filter-row {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: flex-end;
    }

    .filter-group {
        flex: 1;
        min-width: 150px;
    }

    .filter-label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 6px;
    }

    .simple-select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 13px;
        background: white;
        cursor: pointer;
        outline: none;
        transition: all 0.2s;
    }

    .simple-select:focus {
        border-color: #0EA5E9;
        box-shadow: 0 0 0 3px rgba(14,165,233,0.1);
    }

    .filter-actions {
        display: flex;
        gap: 10px;
    }

    .simple-btn-primary {
        background: #0EA5E9;
        color: white;
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }

    .simple-btn-primary:hover {
        background: #0284C7;
        color: white;
        transform: translateY(-1px);
    }

    .simple-btn-outline {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        color: #475569;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .simple-btn-outline:hover {
        background: #e2e8f0;
    }

    /* Cards Grid */
    .cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 24px;
    }

    /* Ulangan Card */
    .ulangan-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s ease;
        position: relative;
    }

    .ulangan-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.08);
    }

    .card-gradient {
        height: 5px;
        width: 100%;
    }

    .card-body-custom {
        padding: 20px;
    }

    .card-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        flex-wrap: wrap;
        gap: 8px;
    }

    .jenis-badge {
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-pg {
        background: #E0F2FE;
        color: #0284C7;
    }

    .badge-uraian {
        background: #FEF3C7;
        color: #D97706;
    }

    .badge-campuran {
        background: #DCFCE7;
        color: #16A34A;
    }

    .tahun-badge {
        font-size: 11px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .card-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 2.8rem;
    }

    .card-mapel {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .card-mapel i {
        font-size: 14px;
        color: #0EA5E9;
    }

    .card-stats {
        display: flex;
        gap: 20px;
        padding-top: 12px;
        margin-bottom: 18px;
        border-top: 1px solid #f1f5f9;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: #475569;
    }

    .stat-item i {
        font-size: 14px;
        color: #0EA5E9;
    }

    .card-action {
        margin-top: 8px;
    }

    .btn-primary-custom {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: #0EA5E9;
        color: white;
        padding: 10px 16px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.2s;
        border: none;
    }

    .btn-primary-custom:hover {
        background: #0284C7;
        color: white;
        transform: translateY(-2px);
    }

    .btn-disabled {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        background: #f1f5f9;
        color: #94a3b8;
        padding: 10px 16px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid #e2e8f0;
        cursor: not-allowed;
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
    }

    /* Responsive */
    @media (max-width: 768px) {
        .filter-row {
            flex-direction: column;
        }
        .filter-actions {
            width: 100%;
        }
        .filter-actions button,
        .filter-actions a {
            flex: 1;
            justify-content: center;
        }
        .cards-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection