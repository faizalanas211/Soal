@extends('layouts.admin')

@section('breadcrumb')
<li class="breadcrumb-item active text-primary fw-semibold">
    Dashboard Ulangan Harian
</li>
@endsection

@section('content')

<div class="dashboard-wrapper">
    {{-- HEADER SECTION --}}
    <div class="dashboard-header mb-4">
        <h3 class="fw-bold mb-1" style="color: #1e3a5f;">Dashboard Ulangan Harian</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            <i class="bx bx-calendar-check me-1"></i> Monitoring pelaksanaan dan hasil ulangan siswa
        </p>
    </div>

    {{-- ================= SUMMARY CARDS ================= --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="premium-card">
                <div class="card-icon bg-soft-blue">
                    <i class="bx bxs-user-graduate"></i>
                </div>
                <div class="card-content">
                    <h6 class="card-label">Total Siswa</h6>
                    <h2 class="card-value">{{ $totalSiswa }}</h2>
                    <div class="progress premium-progress">
                        <div class="progress-bar bg-blue" style="width:100%"></div>
                    </div>
                    <p class="card-subtitle mt-2">Seluruh siswa terdaftar</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="premium-card">
                <div class="card-icon bg-soft-cyan">
                    <i class="bx bxs-book"></i>
                </div>
                <div class="card-content">
                    <h6 class="card-label">Jumlah Ulangan</h6>
                    <h2 class="card-value">{{ $totalUlangan }}</h2>
                    <div class="progress premium-progress">
                        <div class="progress-bar bg-cyan" style="width: 100%"></div>
                    </div>
                    <p class="card-subtitle mt-2">Total ujian tersedia</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="premium-card">
                <div class="card-icon bg-soft-success">
                    <i class="bx bxs-category"></i>
                </div>
                <div class="card-content">
                    <h6 class="card-label">Jumlah Mapel</h6>
                    <h2 class="card-value">{{ $totalMapel }}</h2>
                    <div class="progress premium-progress">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                    <p class="card-subtitle mt-2">Mata pelajaran aktif</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="premium-card">
                <div class="card-icon bg-soft-warning">
                    <i class="bx bxs-buildings"></i>
                </div>
                <div class="card-content">
                    <h6 class="card-label">Jumlah Kelas</h6>
                    <h2 class="card-value">{{ $totalKelas }}</h2>
                    <div class="progress premium-progress">
                        <div class="progress-bar bg-warning" style="width: 100%"></div>
                    </div>
                    <p class="card-subtitle mt-2">Kelas yang terdaftar</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= CHARTS SECTION ================= --}}
    <div class="row g-4">
        {{-- Bar Chart --}}
        <div class="col-lg-7">
            <div class="premium-chart-card">
                <div class="chart-header">
                    <h5 class="fw-semibold mb-0">
                        <i class="bx bx-stats"></i> Statistik Hasil Ulangan Harian
                    </h5>
                    <p class="text-muted small mb-0">Perbandingan siswa lulus & tidak lulus per mata pelajaran</p>
                </div>
                <div class="chart-body">
                    <canvas id="ulanganChart" height="250"></canvas>
                </div>
            </div>
        </div>

        {{-- Doughnut Chart --}}
        <div class="col-lg-5">
            <div class="premium-chart-card">
                <div class="chart-header">
                    <h5 class="fw-semibold mb-0">
                        <i class="bx bx-pie-chart-alt"></i> Persentasi Kelulusan
                    </h5>
                    <p class="text-muted small mb-0">Rata-rata kelulusan seluruh mata pelajaran</p>
                </div>
                <div class="chart-body text-center">
                    <canvas id="kelulusanChart" height="220"></canvas>
                    <div class="mt-3">
                        <span class="badge bg-blue me-2">✓ Lulus: {{ $persenLulus }}%</span>
                        <span class="badge bg-warning">✗ Tidak Lulus: {{ $persenTidakLulus }}%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= RECENT ACTIVITY ================= --}}
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="premium-table-card">
                <div class="card-header-custom">
                    <h5 class="fw-semibold mb-0">
                        <i class="bx bx-time"></i> Aktivitas Terbaru
                    </h5>
                    <a href="{{ route('admin.ulangan.riwayat') }}" class="btn-link-custom">Lihat Semua <i class="bx bx-chevron-right"></i></a>
                </div>
                <div class="table-responsive">
                    <table class="table premium-table">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Mata Pelajaran</th>
                                <th>Nilai</th>
                                <th>Status</th>
                                <th>Waktu Pengerjaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aktivitasTerbaru as $aktivitas)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($aktivitas->user->name) }}&background=0EA5E9&color=fff&size=32" class="avatar-sm rounded-circle">
                                        <span>{{ $aktivitas->user->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $aktivitas->ulangan->mapel->nama_mapel ?? '-' }}</td>
                                <td><span class="fw-semibold {{ $aktivitas->nilai >= 75 ? 'text-blue' : 'text-warning' }}">{{ $aktivitas->nilai }}</span></td>
                                <td>
                                    <span class="badge-status {{ $aktivitas->nilai >= 75 ? 'success' : 'warning' }}">
                                        {{ $aktivitas->nilai >= 75 ? 'Lulus' : 'Tidak Lulus' }}
                                    </span>
                                </td>
                                <td><i class="bx bx-time me-1"></i>{{ $aktivitas->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="bx bx-info-circle fs-4"></i>
                                    <p class="mb-0 mt-2">Belum ada aktivitas pengerjaan ulangan</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Dashboard Wrapper */
    .dashboard-wrapper {
        padding: 0 0 20px 0;
    }

    /* Premium Card Style */
    .premium-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 24px;
        padding: 1.5rem;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(14, 165, 233, 0.12);
        transition: all 0.3s ease;
        display: flex;
        gap: 1rem;
        align-items: flex-start;
        height: 100%;
    }

    .premium-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 32px rgba(14, 165, 233, 0.1);
        border-color: rgba(14, 165, 233, 0.25);
    }

    .card-icon {
        width: 52px;
        height: 52px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        flex-shrink: 0;
    }

    .bg-soft-blue {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #2563eb;
    }

    .bg-soft-cyan {
        background: linear-gradient(135deg, #cffafe 0%, #a5f3fc 100%);
        color: #0891b2;
    }

    .bg-soft-success {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #16a34a;
    }

    .bg-soft-warning {
        background: linear-gradient(135deg, #fed7aa 0%, #fde68a 100%);
        color: #d97706;
    }

    .card-content {
        flex: 1;
    }

    .card-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 0.25rem;
    }

    .card-value {
        font-size: 2rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 0.75rem;
        line-height: 1.2;
    }

    .card-subtitle {
        font-size: 0.7rem;
        color: #94a3b8;
        margin-top: 0.5rem;
    }

    /* Progress Bar */
    .premium-progress {
        height: 6px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-bar.bg-blue {
        background: linear-gradient(90deg, #0EA5E9, #3B82F6);
    }

    .progress-bar.bg-cyan {
        background: linear-gradient(90deg, #06b6d4, #0891b2);
    }

    .progress-bar.bg-success {
        background: linear-gradient(90deg, #22c55e, #16a34a);
    }

    .progress-bar.bg-warning {
        background: linear-gradient(90deg, #f59e0b, #d97706);
    }

    /* Chart Card */
    .premium-chart-card {
        background: #ffffff;
        border-radius: 24px;
        padding: 1.25rem;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(14, 165, 233, 0.12);
        transition: all 0.3s ease;
        height: 100%;
    }

    .premium-chart-card:hover {
        box-shadow: 0 12px 28px rgba(14, 165, 233, 0.08);
    }

    .chart-header {
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #eef2ff;
    }

    .chart-header h5 {
        color: #1e3a5f;
    }

    .chart-header h5 i {
        color: #0EA5E9;
        margin-right: 8px;
    }

    .chart-body {
        padding: 0.5rem 0;
    }

    /* Table Card */
    .premium-table-card {
        background: #ffffff;
        border-radius: 24px;
        padding: 1.25rem;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(14, 165, 233, 0.12);
    }

    .card-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #eef2ff;
    }

    .card-header-custom h5 {
        color: #1e3a5f;
    }

    .card-header-custom h5 i {
        color: #0EA5E9;
        margin-right: 8px;
    }

    .btn-link-custom {
        color: #0EA5E9;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-link-custom:hover {
        color: #0284C7;
        transform: translateX(3px);
        display: inline-block;
    }

    /* Premium Table */
    .premium-table {
        margin-bottom: 0;
    }

    .premium-table thead th {
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: 0.8rem;
        padding: 1rem 0.75rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .premium-table tbody td {
        padding: 0.9rem 0.75rem;
        vertical-align: middle;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    .avatar-sm {
        width: 32px;
        height: 32px;
        object-fit: cover;
    }

    .text-blue {
        color: #0EA5E9 !important;
        font-weight: 700;
    }

    .text-warning {
        color: #f59e0b !important;
        font-weight: 700;
    }

    .badge-status {
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .badge-status.success {
        background: #dcfce7;
        color: #16a34a;
    }

    .badge-status.warning {
        background: #fed7aa;
        color: #d97706;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Bar Chart
    const barCtx = document.getElementById('ulanganChart').getContext('2d');
    const chartData = @json($chartData);
    
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [
                {
                    label: 'Lulus',
                    data: chartData.lulus,
                    backgroundColor: '#0EA5E9',
                    borderRadius: 10,
                    barPercentage: 0.65,
                    categoryPercentage: 0.8
                },
                {
                    label: 'Tidak Lulus',
                    data: chartData.tidakLulus,
                    backgroundColor: '#F59E0B',
                    borderRadius: 10,
                    barPercentage: 0.65,
                    categoryPercentage: 0.8
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10,
                        font: { size: 11 }
                    }
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    titleColor: '#fff',
                    bodyColor: '#cbd5e1',
                    padding: 10,
                    cornerRadius: 8
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#e2e8f0', drawBorder: false },
                    ticks: { stepSize: 10, font: { size: 11 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11, weight: '500' } }
                }
            }
        }
    });

    // Doughnut Chart (Persentasi Kelulusan)
    const donutCtx = document.getElementById('kelulusanChart').getContext('2d');
    new Chart(donutCtx, {
        type: 'doughnut',
        data: {
            labels: ['Lulus', 'Tidak Lulus'],
            datasets: [{
                data: [{{ $persenLulus }}, {{ $persenTidakLulus }}],
                backgroundColor: ['#0EA5E9', '#F59E0B'],
                borderWidth: 0,
                borderRadius: 8,
                spacing: 5,
                cutout: '65%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10,
                        font: { size: 11 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.label}: ${context.raw}%`;
                        }
                    }
                }
            }
        }
    });
</script>

@endsection