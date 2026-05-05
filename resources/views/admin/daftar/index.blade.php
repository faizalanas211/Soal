@extends('layouts.admin')

@section('breadcrumb')
<li class="breadcrumb-item active">Daftar Siswa</li>
@endsection

@section('content')

<div class="siswa-simple">
    {{-- HEADER --}}
    <div class="simple-header">
        <div class="simple-title">
            <h3>Daftar Siswa</h3>
            <p>Kelola data siswa beserta akun login mereka</p>
        </div>
        <a href="{{ route('admin.daftar.create') }}" class="simple-btn-primary">
            <i class="bx bx-plus"></i> Tambah Siswa
        </a>
    </div>

    {{-- STATS ROW --}}
    <div class="simple-stats">
        <div class="stat-card">
            <div class="stat-value">{{ $siswas->total() }}</div>
            <div class="stat-label">Total Siswa</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $kelasXCount ?? 0 }}</div>
            <div class="stat-label">Kelas X</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $kelasXICount ?? 0 }}</div>
            <div class="stat-label">Kelas XI</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $kelasXIICount ?? 0 }}</div>
            <div class="stat-label">Kelas XII</div>
        </div>
    </div>

    {{-- FILTERS --}}
    <div class="simple-filters">
        <div class="filter-group">
            <input type="text" id="searchInput" placeholder="Cari nama atau NIS..." class="simple-search">
        </div>
        <select id="kelasFilter" class="simple-select">
            <option value="">Semua Kelas</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}">{{ $class->nama_kelas }}</option>
            @endforeach
        </select>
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
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @forelse ($siswas as $index => $siswa)
                    <tr data-kelas-id="{{ $siswa->kelas_id }}" data-nama="{{ strtolower($siswa->nama) }}" data-nis="{{ $siswa->nis }}">
                        <td>{{ ($siswas->currentPage() - 1) * $siswas->perPage() + $index + 1 }}</td>
                        <td class="nis-cell">{{ $siswa->nis }}</td>
                        <td>
                            <div class="student-cell">
                                <div class="student-avatar-simple" style="background: #0EA5E9;">
                                    {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                                </div>
                                <span>{{ $siswa->nama }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="kelas-badge">
                                {{ $siswa->kelas->nama_kelas ?? 'Kelas tidak ditemukan' }}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons" style="display: flex; gap: 6px;">
                                {{-- Tombol Detail --}}
                                <button type="button"
                                    class="simple-btn-detail"
                                    data-id="{{ $siswa->id }}"
                                    data-nama="{{ $siswa->nama }}"
                                    data-nis="{{ $siswa->nis }}"
                                    data-kelas="{{ $siswa->kelas->nama_kelas ?? '-' }}"
                                    data-kelas-id="{{ $siswa->kelas_id }}"
                                    data-email="{{ $siswa->user->email ?? '-' }}"
                                    data-username="{{ $siswa->user->username ?? '-' }}">
                                    <i class="bx bx-show-alt"></i>
                                </button>

                                {{-- Tombol Edit --}}
                                <button type="button"
                                    class="simple-btn-edit"
                                    data-id="{{ $siswa->id }}"
                                    data-nama="{{ $siswa->nama }}"
                                    data-nis="{{ $siswa->nis }}"
                                    data-kelas-id="{{ $siswa->kelas_id }}"
                                    data-email="{{ $siswa->user->email ?? '-' }}"
                                    data-username="{{ $siswa->user->username ?? '-' }}">
                                    <i class="bx bx-edit"></i>
                                </button>

                                {{-- Tombol Reset Password --}}
                                <button type="button"
                                    class="simple-btn-reset"
                                    data-id="{{ $siswa->id }}"
                                    data-nama="{{ $siswa->nama }}">
                                    <i class="bx bx-lock"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-simple">
                            <i class="bx bx-folder-open"></i>
                            <p>Data siswa belum tersedia</p>
                            <a href="{{ route('admin.daftar.create') }}">Tambah siswa sekarang</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        <table>
    </div>

    {{-- PAGINATION --}}
    <div class="simple-pagination">
        <div class="pagination-info">
            Menampilkan {{ $siswas->firstItem() }} – {{ $siswas->lastItem() }} dari {{ $siswas->total() }} siswa
        </div>
        <div>
            {{ $siswas->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

{{-- ================= MODAL DETAIL ================= --}}
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content simple-modal">
            <div class="modal-header simple-modal-header">
                <h5 class="modal-title">Detail Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="detail-row">
                    <div class="detail-label">NIS</div>
                    <div class="detail-value" id="d-nis">-</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Nama Lengkap</div>
                    <div class="detail-value" id="d-nama">-</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Kelas</div>
                    <div class="detail-value" id="d-kelas">-</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Username</div>
                    <div class="detail-value" id="d-username">-</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Email</div>
                    <div class="detail-value" id="d-email">-</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Role</div>
                    <div class="detail-value">
                        <span class="role-badge">Siswa</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer simple-modal-footer">
                <button type="button" class="simple-btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- ================= MODAL EDIT ================= --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content simple-modal">
            <div class="modal-header simple-modal-header">
                <h5 class="modal-title">Edit Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">NIS</label>
                        <input type="text" name="nis" id="e-nis" class="simple-input" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Nama Siswa</label>
                        <input type="text" name="nama" id="e-nama" class="simple-input" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Kelas</label>
                        <select name="kelas_id" id="e-kelas_id" class="simple-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->nama_kelas }} - {{ $class->jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" id="e-username" class="simple-input">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="e-email" class="simple-input">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Password Baru (opsional)</label>
                        <div class="password-wrapper">
                            <input type="password" name="password" id="e-password" class="simple-input" placeholder="Kosongkan jika tidak diubah">
                            <span class="password-toggle" onclick="togglePassword('e-password')">
                                <i class="bx bx-hide"></i>
                            </span>
                        </div>
                        <div class="form-hint">
                            <i class="bx bx-info-circle"></i> Isi hanya jika ingin mengganti password
                        </div>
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

{{-- ================= MODAL RESET PASSWORD ================= --}}
<div class="modal fade" id="resetModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content simple-modal">
            <div class="modal-header simple-modal-header">
                <h5 class="modal-title">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="resetForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <p>Reset password untuk siswa: <strong id="r-nama">-</strong></p>
                    <div class="form-group mb-3">
                        <label class="form-label">Password Baru</label>
                        <div class="password-wrapper">
                            <input type="password" name="password" id="r-password" class="simple-input" required>
                            <span class="password-toggle" onclick="togglePassword('r-password')">
                                <i class="bx bx-hide"></i>
                            </span>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <div class="password-wrapper">
                            <input type="password" name="password_confirmation" id="r-password-confirm" class="simple-input" required>
                            <span class="password-toggle" onclick="togglePassword('r-password-confirm')">
                                <i class="bx bx-hide"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer simple-modal-footer">
                    <button type="button" class="simple-btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="simple-btn-primary">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('css')
<style>
    /* SIMPLE STYLE - CLEAN & PROFESSIONAL */
    .siswa-simple {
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
        border-radius: 6px;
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

    /* Stats Cards */
    .simple-stats {
        display: flex;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .stat-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px 24px;
        min-width: 120px;
        text-align: center;
    }

    .stat-value {
        font-size: 24px;
        font-weight: 700;
        color: #0EA5E9;
    }

    .stat-label {
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
    }

    /* Filters */
    .simple-filters {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .simple-search {
        padding: 8px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        width: 260px;
        outline: none;
        transition: all 0.2s;
    }

    .simple-search:focus {
        border-color: #0EA5E9;
    }

    .simple-select {
        padding: 8px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        background: white;
        cursor: pointer;
        outline: none;
    }

    .simple-select:focus {
        border-color: #0EA5E9;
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
    }

    .simple-table tbody tr:hover {
        background: #fafcff;
    }

    .nis-cell {
        font-family: monospace;
        font-weight: 500;
        color: #0EA5E9;
    }

    .student-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .student-avatar-simple {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 13px;
    }

    .kelas-badge {
        background: #f1f5f9;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        color: #475569;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 6px;
    }

    .simple-btn-detail,
    .simple-btn-edit,
    .simple-btn-reset {
        background: none;
        border: 1px solid #e2e8f0;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
        color: #475569;
        transition: all 0.2s;
    }

    .simple-btn-detail:hover {
        background: #0EA5E9;
        border-color: #0EA5E9;
        color: white;
    }

    .simple-btn-edit:hover {
        background: #f59e0b;
        border-color: #f59e0b;
        color: white;
    }

    .simple-btn-reset:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
    }

    .empty-simple {
        text-align: center;
        padding: 50px !important;
        color: #94a3b8;
    }

    .empty-simple i {
        font-size: 48px;
        margin-bottom: 12px;
        display: block;
    }

    .empty-simple a {
        color: #0EA5E9;
        text-decoration: none;
        margin-top: 10px;
        display: inline-block;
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
    }

    .simple-pagination .pagination {
        margin: 0;
        gap: 4px;
    }

    .simple-pagination .page-link {
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        padding: 6px 12px;
        font-size: 12px;
        color: #475569;
    }

    .simple-pagination .page-item.active .page-link {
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

    .detail-row {
        display: flex;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-label {
        width: 100px;
        font-size: 12px;
        color: #64748b;
        font-weight: 500;
    }

    .detail-value {
        flex: 1;
        font-size: 13px;
        color: #1e293b;
        font-weight: 500;
    }

    .role-badge {
        background: #E0F2FE;
        color: #0EA5E9;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 11px;
    }

    .simple-btn-secondary {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 8px 20px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        color: #475569;
        transition: all 0.2s;
    }

    .simple-btn-secondary:hover {
        background: #e2e8f0;
    }

    /* Form Styles for Modal */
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

    .password-wrapper {
        position: relative;
    }

    .password-wrapper .simple-input {
        padding-right: 40px;
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #94a3b8;
        transition: all 0.2s;
    }

    .password-toggle:hover {
        color: #0EA5E9;
    }

    .form-hint {
        font-size: 11px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 4px;
    }
</style>
@endpush

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Search & Filter
    const searchInput = document.getElementById('searchInput');
    const kelasFilter = document.getElementById('kelasFilter');
    const rows = document.querySelectorAll('#tableBody tr');

    function filterTable() {
        const searchTerm = searchInput ? searchInput.value.toLowerCase() : '';
        const kelasId = kelasFilter ? kelasFilter.value : '';

        rows.forEach(row => {
            if (row.classList.contains('empty-simple') || row.querySelector('td[colspan]')) return;
            
            const nama = (row.dataset.nama || '').toLowerCase();
            const nis = (row.dataset.nis || '').toLowerCase();
            const kelasIdRow = row.dataset.kelasId || '';
            
            const matchSearch = nama.includes(searchTerm) || nis.includes(searchTerm);
            const matchKelas = !kelasId || kelasIdRow === kelasId;
            
            row.style.display = (matchSearch && matchKelas) ? '' : 'none';
        });
    }

    if (searchInput) searchInput.addEventListener('keyup', filterTable);
    if (kelasFilter) kelasFilter.addEventListener('change', filterTable);

    // ================= MODAL DETAIL =================
    const detailBtns = document.querySelectorAll('.simple-btn-detail');
    const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));

    detailBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('d-nama').innerText = this.dataset.nama;
            document.getElementById('d-nis').innerText = this.dataset.nis;
            document.getElementById('d-kelas').innerText = this.dataset.kelas;
            document.getElementById('d-username').innerText = this.dataset.username || '-';
            document.getElementById('d-email').innerText = this.dataset.email || '-';
            detailModal.show();
        });
    });

    // ================= MODAL EDIT =================
    const editBtns = document.querySelectorAll('.simple-btn-edit');
    const editModal = new bootstrap.Modal(document.getElementById('editModal'));
    const editForm = document.getElementById('editForm');

    editBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            editForm.action = `/admin/daftar/${id}`;
            
            document.getElementById('e-nis').value = this.dataset.nis;
            document.getElementById('e-nama').value = this.dataset.nama;
            document.getElementById('e-kelas_id').value = this.dataset.kelasId;
            document.getElementById('e-username').value = this.dataset.username || '';
            document.getElementById('e-email').value = this.dataset.email || '';
            document.getElementById('e-password').value = '';
            
            editModal.show();
        });
    });

    // ================= MODAL RESET PASSWORD =================
    const resetBtns = document.querySelectorAll('.simple-btn-reset');
    const resetModal = new bootstrap.Modal(document.getElementById('resetModal'));
    const resetForm = document.getElementById('resetForm');

    resetBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const nama = this.dataset.nama;
            resetForm.action = `/admin/daftar/${id}/reset-password`;
            document.getElementById('r-nama').innerText = nama;
            document.getElementById('r-password').value = '';
            document.getElementById('r-password-confirm').value = '';
            resetModal.show();
        });
    });
});

// Toggle Password Visibility
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = input.parentElement.querySelector('.password-toggle i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bx-hide');
        icon.classList.add('bx-show');
    } else {
        input.type = 'password';
        icon.classList.remove('bx-show');
        icon.classList.add('bx-hide');
    }
}
</script>
@endpush