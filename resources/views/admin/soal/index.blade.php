@extends('layouts.admin')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.mapel.index') }}">Mata Pelajaran</a>
</li>
<li class="breadcrumb-item active">Kelola Soal</li>
@endsection

@section('content')

<div class="soal-simple">
    {{-- HEADER INFO ULANGAN --}}
    <div class="info-card">
        <div class="info-icon">
            <i class="bx bx-file-blank"></i>
        </div>
        <div class="info-content">
            <h4 class="fw-bold mb-1">{{ $ulangan->judul }}</h4>
            <div class="info-meta">
                <span class="meta-badge">
                    <i class="bx bx-category"></i> {{ strtoupper($ulangan->jenis) }}
                </span>
                <span class="meta-badge">
                    <i class="bx bx-time"></i> {{ $ulangan->durasi }} menit
                </span>
            </div>
        </div>
    </div>

    {{-- DAFTAR SOAL --}}
    <div class="simple-table-wrapper">
        <div class="table-header-custom">
            <h5 class="fw-semibold mb-0">
                <i class="bx bx-list-check"></i> Daftar Soal
            </h5>
            <button type="button" class="simple-btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahSoal">
                <i class="bx bx-plus"></i> Tambah Soal
            </button>
        </div>

        {{-- FLASH MESSAGE --}}
        @if(session('success'))
            <div class="simple-alert success">
                <i class="bx bx-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="simple-table">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Pertanyaan</th>
                        <th width="100">Tipe</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($soals as $soal)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <div class="soal-cell">
                                    <div class="soal-avatar" style="background: #0EA5E9;">
                                        <i class="bx bx-question-mark"></i>
                                    </div>
                                    <span>{{ $soal->pertanyaan }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="tipe-badge tipe-pg">PG</span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" class="simple-btn-edit" data-bs-toggle="modal" data-bs-target="#editSoal{{ $soal->id }}" title="Edit">
                                        <i class="bx bx-edit-alt"></i>
                                    </button>
                                    <form action="{{ route('admin.soal.destroy', [$ulangan->id, $soal->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus soal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="simple-btn-delete" title="Hapus">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- ================= MODAL EDIT SOAL ================= --}}
                        <div class="modal fade" id="editSoal{{ $soal->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content simple-modal">
                                    <form action="{{ route('admin.soal.update', [$ulangan->id, $soal->id]) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header simple-modal-header">
                                            <h5 class="modal-title">Edit Soal</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group mb-3">
                                                <label class="form-label">Pertanyaan <span class="required">*</span></label>
                                                <textarea name="pertanyaan" class="simple-textarea" rows="3" required>{{ $soal->pertanyaan }}</textarea>
                                            </div>

                                            <input type="hidden" name="tipe" value="pg">

                                            {{-- OPSI PG --}}
                                            <div class="opsi-container">
                                                <label class="form-label mb-2">Opsi Jawaban</label>
                                                @foreach($soal->opsi as $opsi)
                                                <div class="opsi-group">
                                                    <span class="opsi-label">{{ $opsi->opsi }}</span>
                                                    <input type="text" name="opsi_{{ $opsi->opsi }}" class="simple-input" value="{{ $opsi->teks }}">
                                                </div>
                                                @endforeach
                                            </div>

                                            <div class="form-group mt-3">
                                                <label class="form-label">Jawaban Benar</label>
                                                <select name="jawaban" class="simple-select">
                                                    @foreach(['A','B','C','D'] as $o)
                                                    <option value="{{ $o }}"
                                                        {{ $soal->opsi->where('opsi',$o)->first()?->is_benar ? 'selected' : '' }}>
                                                        {{ $o }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer simple-modal-footer">
                                            <button type="button" class="simple-btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="simple-btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        {{-- END MODAL EDIT --}}
                    @empty
                        <tr class="empty-row">
                            <td colspan="4" class="empty-simple">
                                <i class="bx bx-folder-open"></i>
                                <p>Belum ada soal untuk ujian ini</p>
                                <button type="button" class="btn-link-empty" data-bs-toggle="modal" data-bs-target="#modalTambahSoal">
                                    Tambah soal sekarang
                                </button>
                            </td>
                        </td>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ================= MODAL TAMBAH SOAL ================= --}}
<div class="modal fade" id="modalTambahSoal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content simple-modal">
            <form action="{{ route('admin.soal.store', $ulangan->id) }}" method="POST">
                @csrf
                <div class="modal-header simple-modal-header">
                    <h5 class="modal-title">Tambah Soal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Pertanyaan <span class="required">*</span></label>
                        <textarea name="pertanyaan" class="simple-textarea" rows="3" required placeholder="Masukkan pertanyaan soal..."></textarea>
                    </div>

                    <input type="hidden" name="tipe" value="pg">

                    {{-- OPSI PG --}}
                    <div id="opsiPG">
                        <div class="opsi-container">
                            <label class="form-label mb-2">Opsi Jawaban</label>
                            @foreach(['A','B','C','D'] as $opsi)
                            <div class="opsi-group">
                                <span class="opsi-label">{{ $opsi }}</span>
                                <input type="text" name="opsi_{{ $opsi }}" class="simple-input" placeholder="Opsi {{ $opsi }}">
                            </div>
                            @endforeach
                        </div>

                        <div class="form-group mt-3">
                            <label class="form-label">Jawaban Benar</label>
                            <select name="jawaban" class="simple-select">
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer simple-modal-footer">
                    <button type="button" class="simple-btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="simple-btn-primary">Simpan Soal</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('css')
<style>
    /* ========== SOAL SIMPLE STYLE ========== */
    .soal-simple {
        padding: 0;
    }

    /* Info Card */
    .info-card {
        background: linear-gradient(135deg, #ffffff, #f8fafc);
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.02);
    }

    .info-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #0EA5E9, #3B82F6);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .info-icon i {
        font-size: 28px;
        color: white;
    }

    .info-content h4 {
        font-size: 18px;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .info-meta {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    .meta-badge {
        background: #f1f5f9;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .meta-badge i {
        color: #0EA5E9;
        font-size: 12px;
    }

    /* Table Header */
    .table-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .table-header-custom h5 {
        font-size: 14px;
        color: #1e293b;
    }

    .table-header-custom h5 i {
        color: #0EA5E9;
        margin-right: 8px;
    }

    /* Simple Table */
    .simple-table-wrapper {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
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

    /* Soal Cell */
    .soal-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .soal-avatar {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 16px;
    }

    /* Tipe Badge - Hanya PG */
    .tipe-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
    }

    .tipe-pg {
        background: #E0F2FE;
        color: #0284C7;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .simple-btn-edit {
        background: none;
        border: 1px solid #e2e8f0;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        color: #475569;
        transition: all 0.2s;
    }

    .simple-btn-edit:hover {
        background: #f59e0b;
        border-color: #f59e0b;
        color: white;
    }

    .simple-btn-delete {
        background: none;
        border: 1px solid #e2e8f0;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        color: #475569;
        transition: all 0.2s;
    }

    .simple-btn-delete:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
    }

    /* Simple Alert */
    .simple-alert {
        background: #f0fdf4;
        border-left: 3px solid #22c55e;
        padding: 12px 16px;
        margin: 16px 20px;
        border-radius: 8px;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #166534;
    }

    .simple-alert i {
        font-size: 18px;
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

    /* Simple Button Primary */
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

    .simple-textarea {
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 13px;
        transition: all 0.2s;
        outline: none;
        width: 100%;
        resize: vertical;
    }

    .simple-textarea:focus {
        border-color: #0EA5E9;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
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

    /* Opsi Container */
    .opsi-container {
        background: #f8fafc;
        padding: 16px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .opsi-group {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }

    .opsi-group:last-child {
        margin-bottom: 0;
    }

    .opsi-label {
        width: 32px;
        height: 32px;
        background: #0EA5E9;
        color: white;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
    }

    .opsi-group .simple-input {
        flex: 1;
    }

    .form-hint {
        font-size: 11px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 4px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .info-card {
            flex-direction: column;
            text-align: center;
        }
        .info-meta {
            justify-content: center;
        }
        .table-header-custom {
            flex-direction: column;
            gap: 12px;
            align-items: flex-start;
        }
        .action-buttons {
            flex-direction: column;
            gap: 6px;
        }
        .opsi-group {
            flex-direction: column;
            align-items: flex-start;
        }
        .opsi-label {
            width: auto;
            padding: 4px 12px;
        }
    }
</style>
@endpush

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tipe soal sudah fixed PG, tidak perlu toggle
});
</script>
@endpush