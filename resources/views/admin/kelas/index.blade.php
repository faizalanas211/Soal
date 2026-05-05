@extends('layouts.admin')

@section('breadcrumb')
<li class="breadcrumb-item active">Daftar Kelas</li>
@endsection

@section('content')

<div class="kelas-simple">
    {{-- HEADER --}}
    <div class="simple-header">
        <div class="simple-title">
            <h3>Daftar Kelas</h3>
            <p>Kelola data master kelas beserta jurusan dan guru pengampu</p>
        </div>
        <button type="button" class="simple-btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
            <i class="bx bx-plus"></i> Tambah Kelas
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
                    <th width="50">No</th>
                    <th>Nama Kelas</th>
                    <th>Jurusan</th>
                    <th>Pengampu</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($all_kelas as $index => $kelas)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div class="kelas-cell">
                                <div class="kelas-avatar" style="background: #0EA5E9;">
                                    {{ strtoupper(substr($kelas->nama_kelas, 0, 1)) }}
                                </div>
                                <span class="fw-semibold">{{ $kelas->nama_kelas }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="jurusan-badge">{{ $kelas->jurusan }}</span>
                        </td>
                        <td>
                            <div class="pengampu-cell">
                                <i class="bx bx-user-circle"></i>
                                {{ $kelas->pengampu }}
                            </div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                {{-- Tombol Edit --}}
                                <button type="button" 
                                        class="simple-btn-edit" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditKelas"
                                        data-id="{{ $kelas->id }}"
                                        data-nama="{{ $kelas->nama_kelas }}"
                                        data-jurusan="{{ $kelas->jurusan }}"
                                        data-pengampu="{{ $kelas->pengampu }}">
                                    <i class="bx bx-edit-alt"></i> Edit
                                </button>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.kelas.destroy', $kelas->id) }}" 
                                      method="POST" 
                                      class="d-inline delete-form"
                                      onsubmit="return confirm('Yakin ingin menghapus kelas {{ $kelas->nama_kelas }}? Data siswa yang terkait dengan kelas ini akan kehilangan kelas.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="simple-btn-delete">
                                        <i class="bx bx-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="empty-row">
                        <td colspan="5" class="empty-simple">
                            <i class="bx bx-folder-open"></i>
                            <p>Data kelas belum tersedia</p>
                            <button type="button" class="btn-link-empty" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
                                Tambah kelas sekarang
                            </button>
                        </td>
                    </table>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ================= MODAL TAMBAH KELAS ================= --}}
<div class="modal fade" id="modalTambahKelas" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content simple-modal">
            <div class="modal-header simple-modal-header">
                <h5 class="modal-title">Tambah Data Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.kelas.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Nama Kelas <span class="required">*</span></label>
                        <input type="text" name="nama_kelas" class="simple-input" placeholder="X TKJ 1" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Jurusan <span class="required">*</span></label>
                        <input type="text" name="jurusan" class="simple-input" placeholder="Teknik Komputer Jaringan" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Guru Pengampu <span class="required">*</span></label>
                        <input type="text" name="pengampu" class="simple-input" placeholder="Nama Lengkap Guru" required>
                        <div class="form-hint">
                            <i class="bx bx-info-circle"></i> Nama wali kelas / guru pengampu
                        </div>
                    </div>
                </div>
                <div class="modal-footer simple-modal-footer">
                    <button type="button" class="simple-btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="simple-btn-primary">Simpan Kelas</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL EDIT KELAS ================= --}}
<div class="modal fade" id="modalEditKelas" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content simple-modal">
            <div class="modal-header simple-modal-header">
                <h5 class="modal-title">Edit Data Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editKelasForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Nama Kelas <span class="required">*</span></label>
                        <input type="text" name="nama_kelas" id="edit_nama_kelas" class="simple-input" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Jurusan <span class="required">*</span></label>
                        <input type="text" name="jurusan" id="edit_jurusan" class="simple-input" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Guru Pengampu <span class="required">*</span></label>
                        <input type="text" name="pengampu" id="edit_pengampu" class="simple-input" required>
                        <div class="form-hint">
                            <i class="bx bx-info-circle"></i> Nama wali kelas / guru pengampu
                        </div>
                    </div>
                </div>
                <div class="modal-footer simple-modal-footer">
                    <button type="button" class="simple-btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="simple-btn-primary">Update Kelas</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('css')
<style>
    /* ========== KELAS SIMPLE STYLE ========== */
    .kelas-simple {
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

    /* Kelas Cell */
    .kelas-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .kelas-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 14px;
    }

    /* Jurusan Badge */
    .jurusan-badge {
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

    .simple-btn-edit {
        background: none;
        border: 1px solid #e2e8f0;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
        color: #475569;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .simple-btn-edit:hover {
        background: #f59e0b;
        border-color: #f59e0b;
        color: white;
        text-decoration: none;
    }

    .simple-btn-delete {
        background: none;
        border: 1px solid #e2e8f0;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
        color: #475569;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .simple-btn-delete:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
    }

    .delete-form {
        display: inline-block;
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
            width: 100%;
        }
        .simple-btn-edit, .simple-btn-delete {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Modal Edit - isi data dari tombol yang diklik
        const editButtons = document.querySelectorAll('.simple-btn-edit[data-bs-target="#modalEditKelas"]');
        const editForm = document.getElementById('editKelasForm');
        
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const nama = this.dataset.nama;
                const jurusan = this.dataset.jurusan;
                const pengampu = this.dataset.pengampu;
                
                // Set form action
                editForm.action = `/admin/kelas/${id}`;
                
                // Set input values
                document.getElementById('edit_nama_kelas').value = nama;
                document.getElementById('edit_jurusan').value = jurusan;
                document.getElementById('edit_pengampu').value = pengampu;
            });
        });
    });
</script>
@endpush