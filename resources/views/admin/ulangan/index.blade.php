@extends('layouts.admin')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.mapel.index') }}">Mata Pelajaran</a>
</li>
<li class="breadcrumb-item active">Daftar Ujian</li>
@endsection

@section('content')

<div class="ujian-simple">
    {{-- HEADER --}}
    <div class="simple-header">
        <div class="simple-title">
            @if(isset($mapel))
                <h3>{{ $mapel->nama_mapel }}</h3>
                <p>Kelola ujian untuk mata pelajaran {{ $mapel->nama_mapel }}</p>
            @else
                <h3>Daftar Ujian</h3>
                <p>Memantau seluruh paket soal ujian yang tersedia</p>
            @endif
        </div>
        <button type="button" class="simple-btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahUlangan">
            <i class="bx bx-plus"></i> {{ isset($mapel) ? 'Tambah Ujian' : 'Buat Ujian Baru' }}
        </button>
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="simple-alert success">
            <i class="bx bx-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- TABLE --}}
    <div class="simple-table-wrapper">
        <table class="simple-table">
            <thead>
                <tr>
                    <th width="50">#</th>
                    @if(!isset($mapel)) 
                        <th>Mata Pelajaran</th> 
                    @endif
                    <th>Judul Ujian</th>
                    <th width="100">Jenis</th>
                    <th width="100">Durasi</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ulangans as $ulangan)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        @if(!isset($mapel))
                            <td>
                                <span class="mapel-badge">{{ $ulangan->mapel->nama_mapel }}</span>
                            </td>
                        @endif
                        <td>
                            <div class="judul-cell">
                                <div class="judul-avatar" style="background: #0EA5E9;">
                                    <i class="bx bx-file-blank"></i>
                                </div>
                                <span class="fw-semibold">{{ $ulangan->judul }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="jenis-badge jenis-pg">Pilihan Ganda</span>
                        </td>
                        <td class="text-center">
                            <span class="durasi-badge">
                                <i class="bx bx-time"></i> {{ $ulangan->durasi }} Menit
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.soal.index', $ulangan->id) }}" class="simple-btn-primary-action" title="Kelola Soal">
                                    <i class="bx bx-list-check"></i> Soal
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="{{ isset($mapel) ? '5' : '6' }}" class="empty-simple">
                            <i class="bx bx-folder-open"></i>
                            <p>Belum ada data ujian tersedia</p>
                            <button type="button" class="btn-link-empty" data-bs-toggle="modal" data-bs-target="#modalTambahUlangan">
                                Buat ujian sekarang
                            </button>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ================= MODAL TAMBAH ULANGAN ================= --}}
<div class="modal fade" id="modalTambahUlangan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content simple-modal">
            <div class="modal-header simple-modal-header">
                <h5 class="modal-title">Buat Ujian Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.ulangan.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    {{-- MATA PELAJARAN --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Mata Pelajaran <span class="required">*</span></label>
                        @if(isset($mapel))
                            <input type="text" class="simple-input" value="{{ $mapel->nama_mapel }}" readonly style="background: #f1f5f9;">
                            <input type="hidden" name="mapel_id" value="{{ $mapel->id }}">
                        @else
                            <select name="mapel_id" class="simple-select" required>
                                <option value="" disabled selected>-- Pilih Mata Pelajaran --</option>
                                @foreach(\App\Models\Mapel::all() as $m)
                                    <option value="{{ $m->id }}">{{ $m->nama_mapel }} - {{ $m->kelompok_mapel }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    {{-- JUDUL UJIAN --}}
                    <div class="form-group mb-3">
                        <label class="form-label">Judul Ujian <span class="required">*</span></label>
                        <input type="text" name="judul" class="simple-input" placeholder="Contoh: Ulangan Harian 1" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Jenis <span class="required">*</span></label>
                                <select name="jenis" class="simple-select" required>
                                    <option value="pg">Pilihan Ganda</option>
                                    {{-- URAIAN DAN CAMPURAN DISABLE DULU --}}
                                    {{-- <option value="uraian">Uraian</option> --}}
                                    {{-- <option value="campuran">Campuran</option> --}}
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label">Durasi (Menit) <span class="required">*</span></label>
                                <input type="number" name="durasi" class="simple-input" placeholder="60" required>
                                <div class="form-hint">
                                    <i class="bx bx-info-circle"></i> Waktu pengerjaan dalam menit
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer simple-modal-footer">
                    <button type="button" class="simple-btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="simple-btn-primary">Simpan Ujian</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('css')
<style>
    /* ========== UJIAN SIMPLE STYLE ========== */
    .ujian-simple {
        padding: 0;
    }

    /* Header */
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

    .simple-btn-primary {
        background: #0EA5E9;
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
        border: none;
        cursor: pointer;
    }

    .simple-btn-primary:hover {
        background: #0284C7;
        color: white;
        transform: translateY(-1px);
    }

    /* Alert */
    .simple-alert {
        background: #f0fdf4;
        border-left: 3px solid #22c55e;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #166534;
    }

    .simple-alert i {
        font-size: 18px;
    }

    /* Table */
    .simple-table-wrapper {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow-x: auto;
    }

    .simple-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .simple-table thead th {
        text-align: left;
        padding: 14px 16px;
        background: #f8fafc;
        font-weight: 600;
        color: #475569;
        border-bottom: 1px solid #e2e8f0;
    }

    .simple-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        vertical-align: middle;
    }

    .simple-table tbody tr:hover {
        background: #fafcff;
    }

    /* Mapel Badge */
    .mapel-badge {
        background: #E0F2FE;
        color: #0284C7;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        display: inline-block;
    }

    /* Judul Cell */
    .judul-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .judul-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
    }

    /* Jenis Badge - Hanya PG */
    .jenis-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
        text-transform: uppercase;
    }

    .jenis-pg {
        background: #E0F2FE;
        color: #0284C7;
    }

    /* Durasi Badge */
    .durasi-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #f1f5f9;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
        color: #475569;
    }

    .durasi-badge i {
        font-size: 12px;
        color: #0EA5E9;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .simple-btn-primary-action {
        background: #0EA5E9;
        color: white;
        padding: 5px 14px;
        border-radius: 6px;
        font-size: 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }

    .simple-btn-primary-action:hover {
        background: #0284C7;
        color: white;
        transform: translateY(-1px);
    }

    /* Empty State */
    .empty-row td {
        padding: 60px 20px !important;
    }

    .empty-simple {
        text-align: center;
        color: #94a3b8;
    }

    .empty-simple i {
        font-size: 48px;
        margin-bottom: 12px;
        display: block;
    }

    .empty-simple p {
        margin-bottom: 12px;
    }

    .btn-link-empty {
        background: none;
        border: none;
        color: #0EA5E9;
        text-decoration: none;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-link-empty:hover {
        text-decoration: underline;
    }

    /* Modal */
    .simple-modal {
        border-radius: 16px;
        border: none;
    }

    .simple-modal-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 18px 24px;
    }

    .simple-modal-header .modal-title {
        font-size: 16px;
        font-weight: 600;
    }

    .simple-modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #e2e8f0;
        gap: 10px;
    }

    /* Form Styles */
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        margin: 0;
    }

    .required {
        color: #ef4444;
    }

    .simple-input {
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 13px;
        transition: all 0.2s;
        outline: none;
        width: 100%;
    }

    .simple-input:focus {
        border-color: #0EA5E9;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
    }

    .simple-input[readonly] {
        background: #f1f5f9;
        cursor: not-allowed;
    }

    .simple-select {
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 13px;
        background: white;
        cursor: pointer;
        outline: none;
        width: 100%;
    }

    .simple-select:focus {
        border-color: #0EA5E9;
    }

    .form-hint {
        font-size: 11px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 4px;
    }

    .simple-btn-secondary {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 8px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        color: #475569;
        transition: all 0.2s;
    }

    .simple-btn-secondary:hover {
        background: #e2e8f0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .simple-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .action-buttons {
            flex-direction: column;
            gap: 6px;
        }
        .simple-btn-primary-action {
            justify-content: center;
        }
    }
</style>
@endpush