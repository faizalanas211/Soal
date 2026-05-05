@extends('layouts.admin')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard Siswa</li>
@endsection

@section('content')

<div class="dashboard-siswa">
    {{-- HEADER --}}
    <div class="simple-header">
        <div class="simple-title">
            <h3>👋 Selamat Datang, {{ Auth::user()->name }}!</h3>
            <p>Informasi ulangan harian dan hasil belajar Anda</p>
        </div>
        <div class="header-badge">
            <span class="kelas-badge">
                <i class="bx bx-buildings"></i> 
                @php
                    $kelasSiswa = Auth::user()->siswa->kelas ?? null;
                @endphp
                @if($kelasSiswa)
                    {{ $kelasSiswa->nama_kelas }} - {{ $kelasSiswa->jurusan }}
                @else
                    Kelas belum diatur
                @endif
            </span>
        </div>
    </div>

    {{-- STATS CARD --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bx bx-task"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ $totalUlangan ?? 0 }}</div>
                <div class="stat-label">Total Ulangan</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bx bx-check-circle"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ $sudahMengerjakan ?? 0 }}</div>
                <div class="stat-label">Sudah Dikerjakan</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bx bx-time-five"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ $belumMengerjakan ?? 0 }}</div>
                <div class="stat-label">Belum Dikerjakan</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="bx bx-trophy"></i>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ $rataRataNilai ?? 0 }}</div>
                <div class="stat-label">Rata-rata Nilai</div>
            </div>
        </div>
    </div>

    {{-- GRAFIK NILAI --}}
    <div class="premium-card">
        <div class="premium-card-header">
            <h5 class="mb-0 fw-semibold">
                <i class="bx bx-line-chart me-2" style="color: #0EA5E9;"></i> Grafik Nilai Ulangan
            </h5>
        </div>
        <div class="premium-card-body">
            @if(!empty($grafikNilai['labels']) && $grafikNilai['labels'][0] != 'Belum Ada Data')
                <canvas id="nilaiChart" height="100"></canvas>
            @else
                <div class="text-center py-5">
                    <i class="bx bx-bar-chart-alt-2" style="font-size: 48px; color: #cbd5e1;"></i>
                    <p class="text-muted mt-2">Belum ada data nilai untuk ditampilkan</p>
                    <small class="text-muted">Kerjakan ulangan untuk melihat grafik nilai Anda</small>
                </div>
            @endif
        </div>
    </div>

    {{-- DAFTAR ULANGAN --}}
    <div class="premium-card mt-3">
        <div class="premium-card-header">
            <h5 class="mb-0 fw-semibold">
                <i class="bx bx-list-check me-2" style="color: #0EA5E9;"></i> Daftar Ulangan
            </h5>
        </div>
        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th>Mata Pelajaran</th>
                        <th>Judul Ulangan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Nilai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarUlangan ?? [] as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->mapel->nama_mapel ?? '-' }}</td>
                            <td>{{ $item->judul }}</td>
                            <td class="text-muted small">{{ $item->created_at ? $item->created_at->format('d/m/Y') : '-' }}</td>
                            <td>
                                @if($item->sudah_dikerjakan)
                                    <span class="status-badge status-selesai">
                                        <i class="bx bx-check-circle"></i> Selesai
                                    </span>
                                @else
                                    <span class="status-badge status-belum">
                                        <i class="bx bx-time-five"></i> Belum
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($item->sudah_dikerjakan && $item->nilai_siswa)
                                    <span class="nilai-badge {{ $item->nilai_siswa >= 75 ? 'nilai-lulus' : 'nilai-gagal' }}">
                                        {{ $item->nilai_siswa }}
                                    </span>
                                @else
                                    <span class="nilai-badge nilai-kosong">-</span>
                                @endif
                            </td>
                            <td>
                                @if($item->sudah_dikerjakan)
                                    <button class="btn-disabled-sm" disabled>Selesai</button>
                                @else
                                    <a href="{{ route('siswa.ulangan.mulai', $item->id) }}" class="btn-primary-sm">
                                        <i class="bx bx-play-circle"></i> Kerjakan
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="6" class="empty-simple">
                                <i class="bx bx-folder-open"></i>
                                <p>Belum ada ulangan yang tersedia</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .dashboard-siswa { padding: 0; }
    .simple-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; flex-wrap: wrap; gap: 16px; }
    .simple-title h3 { font-size: 22px; font-weight: 700; margin: 0 0 6px 0; color: #1e293b; }
    .simple-title p { font-size: 13px; color: #64748b; margin: 0; }
    .header-badge .kelas-badge { background: #E0F2FE; color: #0284C7; padding: 8px 20px; border-radius: 40px; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; }

    .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 28px; }
    .stat-card { background: white; border: 1px solid #eef2ff; border-radius: 20px; padding: 20px; display: flex; align-items: center; gap: 16px; transition: all 0.2s; }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.05); border-color: #0EA5E9; }
    .stat-icon i { font-size: 36px; color: #0EA5E9; }
    .stat-content { flex: 1; }
    .stat-value { font-size: 28px; font-weight: 800; color: #1e293b; line-height: 1.2; }
    .stat-label { font-size: 11px; color: #64748b; margin-top: 4px; }

    .premium-card { background: white; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; }
    .premium-card-header { padding: 16px 24px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
    .premium-card-header h5 { font-size: 14px; color: #1e293b; }
    .premium-card-body { padding: 24px; }

    .premium-table { width: 100%; border-collapse: collapse; }
    .premium-table thead th { text-align: left; padding: 14px 16px; background: #f8fafc; font-weight: 600; color: #475569; font-size: 12px; border-bottom: 1px solid #e2e8f0; }
    .premium-table tbody td { padding: 12px 16px; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 13px; vertical-align: middle; }

    .status-badge { display: inline-flex; align-items: center; gap: 4px; padding: 4px 12px; border-radius: 30px; font-size: 11px; font-weight: 600; }
    .status-selesai { background: #dcfce7; color: #16a34a; }
    .status-belum { background: #fef3c7; color: #d97706; }

    .nilai-badge { display: inline-block; padding: 4px 12px; border-radius: 30px; font-size: 12px; font-weight: 700; min-width: 50px; text-align: center; }
    .nilai-lulus { background: #dcfce7; color: #16a34a; }
    .nilai-gagal { background: #fee2e2; color: #dc2626; }
    .nilai-kosong { background: #f1f5f9; color: #94a3b8; }

    .btn-primary-sm { background: #0EA5E9; color: white; padding: 5px 14px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; transition: all 0.2s; }
    .btn-primary-sm:hover { background: #0284C7; transform: translateY(-1px); }
    .btn-disabled-sm { background: #f1f5f9; color: #94a3b8; padding: 5px 14px; border-radius: 6px; font-size: 11px; font-weight: 600; border: none; cursor: not-allowed; }

    .empty-row td { padding: 60px 20px !important; }
    .empty-simple { text-align: center; color: #94a3b8; }
    .empty-simple i { font-size: 48px; margin-bottom: 12px; display: block; }

    @media (max-width: 768px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .simple-header { flex-direction: column; align-items: flex-start; }
        .premium-table thead th, .premium-table tbody td { font-size: 11px; padding: 10px 12px; }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chartData = @json($grafikNilai ?? ['labels' => ['Belum Ada Data'], 'values' => [0]]);
    
    if (chartData.labels && chartData.labels[0] != 'Belum Ada Data' && chartData.values && chartData.values.length > 0) {
        const ctx = document.getElementById('nilaiChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                        label: 'Nilai',
                        data: chartData.values,
                        borderColor: '#0EA5E9',
                        backgroundColor: 'rgba(14, 165, 233, 0.08)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 5,
                        pointBackgroundColor: '#0EA5E9',
                        pointBorderColor: 'white',
                        pointBorderWidth: 2,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 10, font: { size: 11 } } },
                        tooltip: { backgroundColor: '#1e293b', titleColor: '#fff', bodyColor: '#cbd5e1', padding: 10, cornerRadius: 8 }
                    },
                    scales: {
                        y: { beginAtZero: true, max: 100, grid: { color: '#e2e8f0' }, ticks: { stepSize: 20, font: { size: 11 } } },
                        x: { grid: { display: false }, ticks: { font: { size: 11, weight: '500' } } }
                    }
                }
            });
        }
    }
});
</script>

@endsection