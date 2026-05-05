@extends('layouts.admin')

@section('breadcrumb')
<li class="breadcrumb-item active">Mata Pelajaran</li>
@endsection

@section('content')

<div class="mapel-simple">
    {{-- HEADER --}}
    <div class="simple-header">
        <div class="simple-title">
            <h3>Mata Pelajaran</h3>
            <p>Kelola data mata pelajaran beserta kelompok dan guru pengampu</p>
        </div>
        <button type="button" class="simple-btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahMapel">
            <i class="bx bx-plus"></i> Tambah Mapel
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
                    <th>Mata Pelajaran</th>
                    <th>Kelompok</th>
                    <th>Guru Pengampu</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mapels as $index => $mapel)
                    <tr>
                        <td class="text-center">
                            {{ ($mapels->currentPage() - 1) * $mapels->perPage() + $index + 1 }}
                        </td>
                        <td>
                            <div class="mapel-cell">
                                <div class="mapel-avatar" style="background: #0EA5E9;">
                                    <i class="bx bx-book-open"></i>
                                </div>
                                <span class="fw-semibold">{{ $mapel->nama_mapel }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="kelompok-badge">{{ $mapel->kelompok_mapel }}</span>
                        </td>
                        <td>
                            <div class="pengampu-cell">
                                <i class="bx bx-user-circle"></i>
                                {{ $mapel->pengampu }}
                            </div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.mapel.show', $mapel->id) }}" class="simple-btn-detail" title="Detail">
                                    <i class="bx bx-show-alt"></i>
                                </a>
                                <form action="{{ route('admin.mapel.destroy', $mapel->id) }}" method="POST" onsubmit="return confirm('Yakin hapus mapel {{ $mapel->nama_mapel }}?')" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="simple-btn-delete" title="Hapus">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="5" class="empty-simple">
                            <i class="bx bx-folder-open"></i>
                            <p>Data mata pelajaran belum tersedia</p>
                            <button type="button" class="btn-link-empty" data-bs-toggle="modal" data-bs-target="#modalTambahMapel">
                                Tambah mapel sekarang
                            </button>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($mapels->hasPages())
    <div class="simple-pagination">
        <div class="pagination-info">
            Menampilkan <strong>{{ $mapels->firstItem() }}</strong> – <strong>{{ $mapels->lastItem() }}</strong> 
            dari <strong>{{ $mapels->total() }}</strong> mapel
        </div>
        <div class="pagination-links">
            {{ $mapels->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>

{{-- ================= MODAL TAMBAH MAPEL ================= --}}
<div class="modal fade" id="modalTambahMapel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content simple-modal">
            <div class="modal-header simple-modal-header">
                <h5 class="modal-title">Tambah Mata Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.mapel.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Nama Mata Pelajaran <span class="required">*</span></label>
                        <input type="text" name="nama_mapel" class="simple-input" placeholder="Misal: Matematika Wajib" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Kelompok Mapel <span class="required">*</span></label>
                        <select name="kelompok_mapel" class="simple-select" required>
                            <option value="" disabled selected>-- Pilih Kelompok --</option>
                            <option value="Muatan Nasional">Muatan Nasional</option>
                            <option value="Muatan Kewilayahan">Muatan Kewilayahan</option>
                            <option value="Produktif / Kejuruan">Produktif / Kejuruan</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Guru Pengampu <span class="required">*</span></label>
                        <input type="text" name="pengampu" class="simple-input" placeholder="Nama Lengkap Guru" required>
                        <div class="form-hint">
                            <i class="bx bx-info-circle"></i> Nama guru yang mengajar mata pelajaran ini
                        </div>
                    </div>
                </div>
                <div class="modal-footer simple-modal-footer">
                    <button type="button" class="simple-btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="simple-btn-primary">Simpan Mapel</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('css')
<style>
    /* ========== MAPEL SIMPLE STYLE ========== */
    .mapel-simple {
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

    /* Mapel Cell */
    .mapel-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .mapel-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
    }

    /* Kelompok Badge */
    .kelompok-badge {
        background: #E0F2FE;
        color: #0284C7;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        display: inline-block;
    }

    /* Pengampu Cell */
    .pengampu-cell {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #475569;
    }

    .pengampu-cell i {
        color: #0EA5E9;
        font-size: 16px;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .simple-btn-detail {
        background: none;
        border: 1px solid #e2e8f0;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        color: #475569;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .simple-btn-detail:hover {
        background: #0EA5E9;
        border-color: #0EA5E9;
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
        display: inline-flex;
        align-items: center;
    }

    .simple-btn-delete:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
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

    /* Pagination */
    .simple-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        font-size: 13px;
        color: #64748b;
        flex-wrap: wrap;
        gap: 12px;
        padding: 16px 20px;
        border-top: 1px solid #eef2ff;
        background: #fafcff;
        border-radius: 0 0 12px 12px;
    }

    .pagination-info {
        font-size: 12px;
    }

    .pagination-links nav {
        margin: 0;
    }

    .pagination-links .pagination {
        margin: 0;
        gap: 4px;
    }

    .pagination-links .page-link {
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        padding: 6px 12px;
        font-size: 12px;
        color: #475569;
    }

    .pagination-links .page-item.active .page-link {
        background: #0EA5E9;
        border-color: #0EA5E9;
        color: white;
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
        .simple-pagination {
            flex-direction: column;
            text-align: center;
        }
        .action-buttons {
            flex-direction: column;
            gap: 4px;
        }
    }
</style>
@endpush