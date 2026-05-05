@extends('layouts.admin')

@section('title', 'Riwayat Ulangan')

@section('content')

<div class="riwayat-admin">
    <div class="simple-header">
        <div class="simple-title">
            <h3>📋 Riwayat Ulangan</h3>
            <p>Lihat daftar ulangan dan siswa yang sudah mengerjakan</p>
        </div>
    </div>

    <div class="cards-grid">
        @forelse($ulangans as $ulangan)
            <div class="riwayat-card">
                <div class="card-gradient" style="background: linear-gradient(90deg, #0EA5E9, #3B82F6);"></div>
                <div class="card-body-custom">
                    <div class="card-header-custom">
                        <span class="mapel-badge">{{ $ulangan->mapel->nama_mapel ?? '-' }}</span>
                        <span class="jumlah-badge">
                            <i class="bx bx-user"></i> {{ $ulangan->hasil_count }} Siswa
                        </span>
                    </div>

                    <h5 class="card-title">{{ $ulangan->judul }}</h5>
                    
                    <div class="card-stats">
                        <div class="stat-item">
                            <i class="bx bx-task"></i>
                            <span>{{ $ulangan->soal->count() }} Soal</span>
                        </div>
                        <div class="stat-item">
                            <i class="bx bx-time"></i>
                            <span>{{ $ulangan->durasi }} Menit</span>
                        </div>
                        <div class="stat-item">
                            <i class="bx bx-calendar"></i>
                            <span>{{ $ulangan->created_at->format('d/m/Y') }}</span>
                        </div>
                    </div>

                    <div class="card-action">
                        <a href="{{ route('admin.ulangan.riwayat.detail', $ulangan->id) }}" class="btn-riwayat">
                            <i class="bx bx-show-alt"></i> Lihat Siswa
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="bx bx-folder-open"></i>
                <h6>Belum Ada Ulangan</h6>
                <p>Belum ada ulangan yang dibuat</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    .riwayat-admin { padding: 0; }
    .simple-header { margin-bottom: 28px; }
    .simple-title h3 { font-size: 22px; font-weight: 700; margin: 0 0 6px 0; color: #1e293b; }
    .simple-title p { font-size: 13px; color: #64748b; margin: 0; }

    .cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 24px;
    }

    .riwayat-card {
        background: white;
        border: 1px solid #eef2ff;
        border-radius: 24px;
        overflow: hidden;
        transition: all 0.35s ease;
    }
    .riwayat-card:hover { transform: translateY(-6px); box-shadow: 0 20px 30px -12px rgba(0,0,0,0.12); border-color: #0EA5E9; }

    .card-gradient { height: 5px; width: 100%; }
    .card-body-custom { padding: 20px; }
    .card-header-custom { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 8px; }
    .mapel-badge { background: #E0F2FE; color: #0284C7; padding: 4px 12px; border-radius: 30px; font-size: 11px; font-weight: 600; }
    .jumlah-badge { background: #dcfce7; color: #16a34a; padding: 4px 12px; border-radius: 30px; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; }

    .card-title { font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 12px; }
    .card-stats { display: flex; gap: 16px; margin-bottom: 18px; padding-top: 8px; border-top: 1px solid #f1f5f9; flex-wrap: wrap; }
    .stat-item { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #475569; }
    .stat-item i { color: #0EA5E9; font-size: 16px; }

    .btn-riwayat {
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
    }
    .btn-riwayat:hover { background: #0284C7; transform: translateY(-2px); }

    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
    }
    .empty-state i { font-size: 64px; color: #cbd5e1; margin-bottom: 16px; display: block; }
    .empty-state h6 { font-size: 16px; color: #475569; margin-bottom: 8px; }
    .empty-state p { font-size: 13px; color: #94a3b8; }
</style>

@endsection