@extends('layouts.admin')

@section('title', 'Koreksi Uraian - ' . $ulangan->judul)

@section('content')

<div class="koreksi-siswa">
    <div class="simple-header">
        <div class="simple-title">
            <h3>📝 {{ $ulangan->judul }}</h3>
            <p>{{ $ulangan->mapel->nama_mapel ?? '-' }} • {{ $ulangan->durasi }} Menit</p>
        </div>
        <a href="{{ route('admin.koreksi.index') }}" class="simple-btn-outline">
            <i class="bx bx-arrow-back"></i> Kembali
        </a>
    </div>

    <div class="premium-card">
        <div class="premium-card-header">
            <h5 class="mb-0 fw-semibold">
                <i class="bx bx-user-check me-2" style="color: #0EA5E9;"></i> Daftar Siswa
            </h5>
        </div>

        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Siswa</th>
                        <th width="100">Nilai PG</th>
                        <th>Status Koreksi</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hasil as $index => $h)
                        @php
                            // Hitung nilai PG
                            $jawabanPG = \App\Models\Jawaban::where('user_id', $h->user_id)
                                ->where('ulangan_id', $ulangan->id)
                                ->whereHas('soal', function($q) {
                                    $q->where('tipe', 'pg');
                                })
                                ->get();
                            
                            $totalPG = $jawabanPG->count();
                            $benarPG = $jawabanPG->where('benar', true)->count();
                            $nilaiPG = $totalPG > 0 ? round(($benarPG / $totalPG) * 100) : 0;
                            
                            // Cek status koreksi uraian
                            $jawabanUraian = \App\Models\Jawaban::where('user_id', $h->user_id)
                                ->where('ulangan_id', $ulangan->id)
                                ->whereHas('soal', function($q) {
                                    $q->where('tipe', 'uraian');
                                })
                                ->get();
                            
                            $totalUraian = $jawabanUraian->count();
                            $dikoreksi = 0;
                            foreach($jawabanUraian as $ju) {
                                if($ju->is_koreksi) $dikoreksi++;
                            }
                            $sudahDikoreksi = ($dikoreksi == $totalUraian) && $totalUraian > 0;
                            $adaUraian = $totalUraian > 0;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $h->user->name ?? '-' }}</td>
                            <td class="text-center">
                                <span class="nilai-pg-badge {{ $nilaiPG >= 75 ? 'nilai-bagus' : 'nilai-kurang' }}">
                                    {{ $nilaiPG }}
                                </span>
                            </td>
                            <td>
                                @if($adaUraian)
                                    @if($sudahDikoreksi)
                                        <span class="status-badge status-active">✓ Selesai Dikoreksi</span>
                                    @else
                                        <span class="status-badge status-warning">⏳ Menunggu Koreksi</span>
                                    @endif
                                @else
                                    <span class="status-badge status-active">✓ Tidak Ada Uraian</span>
                                @endif
                            </td>
                            <td>
                                @if($adaUraian && !$sudahDikoreksi)
                                    <a href="{{ route('admin.koreksi.show', [$ulangan->id, $h->id]) }}" class="btn-koreksi-siswa">
                                        <i class="bx bx-edit-alt"></i> Koreksi
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="5" class="empty-simple">
                                <i class="bx bx-folder-open"></i>
                                <p>Belum ada siswa yang mengerjakan ulangan ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .koreksi-siswa { padding: 0; }
    .simple-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
    .simple-title h3 { font-size: 20px; font-weight: 600; margin: 0 0 4px 0; color: #1e293b; }
    .simple-title p { font-size: 13px; color: #64748b; margin: 0; }
    .simple-btn-outline { background: #f1f5f9; border: 1px solid #e2e8f0; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 500; color: #475569; display: inline-flex; align-items: center; gap: 6px; }
    .simple-btn-outline:hover { background: #e2e8f0; }

    .premium-card { background: white; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; }
    .premium-card-header { padding: 16px 24px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }

    .premium-table { width: 100%; border-collapse: collapse; }
    .premium-table thead th { text-align: left; padding: 14px 16px; background: #f8fafc; font-weight: 600; color: #475569; font-size: 13px; border-bottom: 1px solid #e2e8f0; }
    .premium-table tbody td { padding: 12px 16px; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 13px; vertical-align: middle; }
    .premium-table tbody tr:hover { background: #fafcff; }

    .nilai-pg-badge { display: inline-block; padding: 4px 12px; border-radius: 30px; font-size: 12px; font-weight: 700; }
    .nilai-bagus { background: #dcfce7; color: #16a34a; }
    .nilai-kurang { background: #fee2e2; color: #dc2626; }

    .status-badge { display: inline-block; padding: 4px 12px; border-radius: 30px; font-size: 11px; font-weight: 600; }
    .status-active { background: #dcfce7; color: #16a34a; }
    .status-warning { background: #fef3c7; color: #d97706; }

    .btn-koreksi-siswa { background: #0EA5E9; color: white; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 500; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s; }
    .btn-koreksi-siswa:hover { background: #0284C7; color: white; }

    .empty-simple { text-align: center; padding: 60px 20px; color: #94a3b8; }
    .empty-simple i { font-size: 64px; margin-bottom: 16px; display: block; }
</style>

@endsection