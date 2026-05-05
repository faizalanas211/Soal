@extends('layouts.admin')

@section('title', 'Riwayat Ulangan - ' . $ulangan->judul)

@section('content')

<div class="riwayat-detail">
    <div class="simple-header">
        <div class="simple-title">
            <h3>📝 {{ $ulangan->judul }}</h3>
            <p>{{ $ulangan->mapel->nama_mapel ?? '-' }} • {{ $ulangan->durasi }} Menit</p>
        </div>
        <a href="{{ route('admin.ulangan.riwayat') }}" class="simple-btn-outline">
            <i class="bx bx-arrow-back"></i> Kembali
        </a>
    </div>

    {{-- STATISTIK --}}
    <div class="stats-summary">
        <div class="stats-card">
            <div class="stats-icon">📊</div>
            <div class="stats-info">
                <div class="stats-label">Total Siswa</div>
                <div class="stats-value">{{ $siswas->count() }}</div>
            </div>
        </div>
        <div class="stats-card">
            <div class="stats-icon">✅</div>
            <div class="stats-info">
                <div class="stats-label">Sudah Mengerjakan</div>
                <div class="stats-value">{{ $hasil->count() }}</div>
            </div>
        </div>
        <div class="stats-card">
            <div class="stats-icon">⏳</div>
            <div class="stats-info">
                <div class="stats-label">Belum Mengerjakan</div>
                <div class="stats-value">{{ $siswas->count() - $hasil->count() }}</div>
            </div>
        </div>
        <div class="stats-card">
            <div class="stats-icon">🎓</div>
            <div class="stats-info">
                <div class="stats-label">Rata-rata Nilai</div>
                <div class="stats-value">{{ $hasil->count() > 0 ? round($hasil->avg('nilai')) : 0 }}</div>
            </div>
        </div>
    </div>

    {{-- TABEL DAFTAR SISWA --}}
    <div class="premium-card">
        <div class="premium-card-header">
            <h5 class="mb-0 fw-semibold">
                <i class="bx bx-user-check me-2" style="color: #0EA5E9;"></i> Daftar Semua Siswa
            </h5>
        </div>

        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Siswa</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th width="130">Status</th>
                        <th width="100">Durasi</th>
                        <th width="100">Nilai</th>
                        <th width="100">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswas as $index => $siswa)
                        @php
                            $hasilData = $hasil->get($siswa->user_id);
                            $nilai = $hasilData->nilai ?? null;
                            $status = $hasilData->status ?? 'belum';
                            $durasiDetik = $hasilData->durasi_detik ?? null;
                            
                            // Format durasi HANYA untuk yang sudah selesai
                            $durasiFormat = '-';
                            if ($status == 'selesai' && $durasiDetik) {
                                $menit = floor($durasiDetik / 60);
                                $detik = $durasiDetik % 60;
                                $durasiFormat = sprintf('%02d:%02d', $menit, $detik);
                            }
                            
                            $sudahMengerjakan = $hasil->has($siswa->user_id);
                            $lulus = $sudahMengerjakan && $nilai >= 75;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $siswa->nama }}</td>
                            <td>{{ $siswa->nis }}</td>
                            <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                            
                            {{-- STATUS --}}
                            <td class="text-center">
                                @if($status == 'berlangsung')
                                    <span class="status-badge status-berlangsung">
                                        <i class="bx bx-loader-circle bx-spin"></i> Berlangsung
                                    </span>
                                @elseif($sudahMengerjakan)
                                    <span class="status-badge status-sudah">
                                        <i class="bx bx-check-circle"></i> Selesai
                                    </span>
                                @else
                                    <span class="status-badge status-belum">
                                        <i class="bx bx-time-five"></i> Belum
                                    </span>
                                @endif
                            </td>
                            
                            {{-- DURASI (HANYA TAMPIL SAAT SELESAI) --}}
                            <td class="text-center">
                                {{ $durasiFormat }}
                            </td>
                            
                            {{-- NILAI --}}
                            <td class="text-center">
                                @if($sudahMengerjakan)
                                    <span class="nilai-badge {{ $lulus ? 'nilai-lulus' : 'nilai-gagal' }}">
                                        {{ $nilai }}
                                    </span>
                                @else
                                    <span class="nilai-badge nilai-kosong">-</span>
                                @endif
                            </td>
                            
                            {{-- KETERANGAN --}}
                            <td class="text-center">
                                @if($status == 'berlangsung')
                                    <span class="keterangan berlangsung">
                                        <i class="bx bx-time-five"></i> Sedang Mengerjakan
                                    </span>
                                @elseif($sudahMengerjakan)
                                    @if($lulus)
                                        <span class="keterangan lulus">✓ Lulus</span>
                                    @else
                                        <span class="keterangan tidak-lulus">✗ Tidak Lulus</span>
                                    @endif
                                @else
                                    <span class="keterangan belum">Belum Mengerjakan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="8" class="empty-simple">
                                <i class="bx bx-folder-open"></i>
                                <p>Belum ada data siswa</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .riwayat-detail { padding: 0; }
    .simple-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
    .simple-title h3 { font-size: 20px; font-weight: 600; margin: 0 0 4px 0; color: #1e293b; }
    .simple-title p { font-size: 13px; color: #64748b; margin: 0; }
    .simple-btn-outline { background: #f1f5f9; border: 1px solid #e2e8f0; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 500; color: #475569; display: inline-flex; align-items: center; gap: 6px; }
    .simple-btn-outline:hover { background: #e2e8f0; }

    .stats-summary {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }
    .stats-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: all 0.2s;
    }
    .stats-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .stats-icon { font-size: 32px; }
    .stats-info { flex: 1; }
    .stats-label { font-size: 11px; color: #64748b; }
    .stats-value { font-size: 24px; font-weight: 700; color: #0EA5E9; }

    .premium-card { background: white; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; }
    .premium-card-header { padding: 16px 24px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }

    .premium-table { width: 100%; border-collapse: collapse; }
    .premium-table thead th { text-align: left; padding: 14px 16px; background: #f8fafc; font-weight: 600; color: #475569; font-size: 13px; border-bottom: 1px solid #e2e8f0; }
    .premium-table tbody td { padding: 12px 16px; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 13px; vertical-align: middle; }

    .status-badge { display: inline-flex; align-items: center; gap: 4px; padding: 4px 12px; border-radius: 30px; font-size: 11px; font-weight: 600; }
    .status-sudah { background: #dcfce7; color: #16a34a; }
    .status-belum { background: #fef3c7; color: #d97706; }
    .status-berlangsung { background: #dbeafe; color: #2563eb; }

    .nilai-badge { display: inline-block; padding: 5px 14px; border-radius: 30px; font-size: 12px; font-weight: 700; min-width: 50px; text-align: center; }
    .nilai-lulus { background: #dcfce7; color: #16a34a; }
    .nilai-gagal { background: #fee2e2; color: #dc2626; }
    .nilai-kosong { background: #f1f5f9; color: #94a3b8; }

    .keterangan { font-size: 11px; font-weight: 600; }
    .lulus { color: #16a34a; }
    .tidak-lulus { color: #dc2626; }
    .belum { color: #d97706; }
    .berlangsung { color: #2563eb; }

    .empty-simple { text-align: center; padding: 60px 20px; color: #94a3b8; }
    .empty-simple i { font-size: 64px; margin-bottom: 16px; display: block; }

    @media (max-width: 768px) {
        .stats-summary { grid-template-columns: repeat(2, 1fr); }
        .simple-header { flex-direction: column; align-items: flex-start; }
        .premium-table thead th, .premium-table tbody td { font-size: 11px; padding: 8px 10px; }
    }
</style>

@endsection