@extends('layouts.admin')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.daftar.index') }}">Daftar Siswa</a>
</li>
<li class="breadcrumb-item active text-primary fw-semibold">
    Detail Siswa
</li>
@endsection

@section('content')

<!-- ================= HEADER PROFILE ================= -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body d-flex align-items-center">

        <!-- Avatar -->
        <div
            style="width:88px;height:88px;border-radius:50%;
                   background:linear-gradient(135deg,#6366f1,#4f46e5);
                   display:flex;align-items:center;justify-content:center;
                   font-size:32px;font-weight:700;color:#fff;">
            {{ strtoupper(substr($siswa->nama, 0, 1)) }}
        </div>

        <!-- Info -->
        <div class="ms-4 flex-grow-1">
            <h4 class="fw-bold mb-1">{{ $siswa->nama }}</h4>
            <div class="text-muted mb-2">
                NIS {{ $siswa->nis }} • 
                Kelas {{ $siswa->kelas->nama_kelas ?? 'Kelas tidak ditemukan' }}
            </div>

            <span class="badge bg-success me-2">AKTIF</span>
            <span class="badge bg-primary text-uppercase">SISWA</span>
        </div>

        <!-- Action -->
        <div class="text-end">
            <a href="{{ route('admin.daftar.edit', $siswa->id) }}" class="btn btn-outline-primary btn-sm me-2">
                <i class="bx bx-edit"></i> Edit
            </a>
            <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#resetPasswordModal">
                <i class="bx bx-lock"></i> Reset Password
            </button>
        </div>

    </div>
</div>

<!-- ================= MINI DASHBOARD ================= -->
<div class="row mb-4">

    <!-- Ulangan -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body text-center">
                <i class="bx bx-edit-alt fs-2 text-primary mb-2"></i>
                <div class="fw-semibold">Ulangan</div>
                <div class="text-muted small">{{ $ulanganDikerjakan ?? 0 }} Dikerjakan</div>
            </div>
        </div>
    </div>

    <!-- Rata-rata -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body text-center">
                <i class="bx bx-bar-chart fs-2 text-success mb-2"></i>
                <div class="fw-semibold">Rata-rata Nilai</div>
                <div class="text-muted small">{{ $rataRataNilai ?? '-' }}</div>
            </div>
        </div>
    </div>

    <!-- Status -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body text-center">
                <i class="bx bx-user-check fs-2 text-info mb-2"></i>
                <div class="fw-semibold">Status Akun</div>
                <div class="text-muted small">Aktif</div>
            </div>
        </div>
    </div>

    <!-- Akun Login (RINGKAS) -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body text-center">
                <i class="bx bx-lock-alt fs-2 text-warning mb-2"></i>
                <div class="fw-semibold">Akun Login</div>

                @if($siswa->user)
                    <div class="text-muted small mt-1">
                        {{ $siswa->user->username ?? '-' }}
                    </div>
                    <span class="badge bg-primary mt-2 text-uppercase">
                        {{ $siswa->user->role ?? 'siswa' }}
                    </span>
                @else
                    <div class="text-muted small mt-1">
                        Belum tersedia
                    </div>
                    <span class="badge bg-secondary mt-2 text-uppercase">
                        belum login
                    </span>
                @endif

            </div>
        </div>
    </div>

</div>

<!-- ================= DETAIL INFORMASI ================= -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-header bg-transparent border-0 pt-4 px-4">
        <h5 class="fw-bold mb-0">
            <i class="bx bx-info-circle me-2"></i>Informasi Lengkap
        </h5>
    </div>
    <div class="card-body pt-0 px-4 pb-4">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td style="width: 140px;" class="text-muted">NIS</td>
                        <td class="fw-semibold">{{ $siswa->nis }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Nama Lengkap</td>
                        <td class="fw-semibold">{{ $siswa->nama }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kelas</td>
                        <td class="fw-semibold">{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jurusan</td>
                        <td class="fw-semibold">{{ $siswa->kelas->jurusan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Guru Pengampu</td>
                        <td class="fw-semibold">{{ $siswa->kelas->pengampu ?? '-' }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td style="width: 140px;" class="text-muted">Username</td>
                        <td class="fw-semibold">{{ $siswa->user->username ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email</td>
                        <td class="fw-semibold">{{ $siswa->user->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Role</td>
                        <td>
                            <span class="badge bg-primary text-uppercase">{{ $siswa->user->role ?? 'siswa' }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Terdaftar Sejak</td>
                        <td class="fw-semibold">{{ $siswa->created_at ? $siswa->created_at->format('d F Y') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ================= FOOTER ================= -->
<div class="d-flex justify-content-end">
    <a href="{{ route('admin.daftar.index') }}" class="btn btn-secondary">
        <i class="bx bx-arrow-back"></i> Kembali
    </a>
</div>

{{-- ================= MODAL RESET PASSWORD ================= --}}
<div class="modal fade" id="resetPasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content simple-modal">
            <div class="modal-header simple-modal-header">
                <h5 class="modal-title">Reset Password Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.daftar.reset-password', $siswa->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body" style="padding: 24px;">
                    <div class="form-group">
                        <label class="form-label">Password Baru</label>
                        <div class="password-wrapper">
                            <input type="password"
                                name="password"
                                id="newPassword"
                                class="simple-input"
                                placeholder="Masukkan password baru"
                                required>
                            <span class="password-toggle" onclick="toggleNewPassword()">
                                <i class="bx bx-hide"></i>
                            </span>
                        </div>
                        <div class="form-hint">
                            <i class="bx bx-info-circle"></i> Minimal 4 karakter
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <div class="password-wrapper">
                            <input type="password"
                                name="password_confirmation"
                                id="confirmPassword"
                                class="simple-input"
                                placeholder="Konfirmasi password baru"
                                required>
                            <span class="password-toggle" onclick="toggleConfirmPassword()">
                                <i class="bx bx-hide"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer simple-modal-footer">
                    <button type="button" class="simple-btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="simple-btn-primary">
                        <i class="bx bx-save"></i> Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('css')
<style>
    /* Additional styles for show page */
    .table-borderless tr td:first-child {
        padding-left: 0;
    }
    
    .table-borderless tr td:last-child {
        padding-right: 0;
    }

    /* Password Wrapper */
    .password-wrapper {
        position: relative;
    }

    .password-wrapper .simple-input {
        padding-right: 40px;
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 13px;
        transition: all 0.2s;
        outline: none;
    }

    .password-wrapper .simple-input:focus {
        border-color: #0EA5E9;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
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

    /* Simple Modal */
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

    .simple-btn-secondary {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 8px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .simple-btn-secondary:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .simple-btn-primary {
        background: #0EA5E9;
        border: none;
        padding: 8px 24px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
    }

    .simple-btn-primary:hover {
        background: #0284C7;
    }
</style>
@endpush

@push('js')
<script>
function toggleNewPassword() {
    const input = document.getElementById('newPassword');
    const icon = document.querySelector('#newPassword + .password-toggle i');
    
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

function toggleConfirmPassword() {
    const input = document.getElementById('confirmPassword');
    const icon = document.querySelector('#confirmPassword + .password-toggle i');
    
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