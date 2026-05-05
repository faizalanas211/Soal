@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')

<div class="profil-siswa">
    <div class="simple-header">
        <div class="simple-title">
            <h3>👤 Profil Saya</h3>
            <p>Informasi akun dan data diri Anda</p>
        </div>
        <button type="button" class="simple-btn-outline" data-bs-toggle="modal" data-bs-target="#editProfilModal">
            <i class="bx bx-edit-alt"></i> Edit Profil
        </button>
    </div>

    <div class="premium-card">
        <div class="premium-card-body">
            {{-- AVATAR & INFO SINGKAT --}}
            <div class="profil-header">
                <div class="avatar-large">
                    <i class="bx bx-user-circle"></i>
                </div>
                <div class="profil-info-header">
                    <h4>{{ Auth::user()->name }}</h4>
                    <p class="text-muted">{{ Auth::user()->role ?? 'Siswa' }}</p>
                </div>
            </div>

            {{-- DETAIL INFORMASI --}}
            <div class="info-section">
                <h5 class="section-title">
                    <i class="bx bx-info-circle"></i> Informasi Akun
                </h5>
                <div class="info-row">
                    <div class="info-label">NIS / NIP</div>
                    <div class="info-value">{{ Auth::user()->nip ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Username</div>
                    <div class="info-value">{{ Auth::user()->username ?? Auth::user()->name }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ Auth::user()->email ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Role</div>
                    <div class="info-value">
                        <span class="badge bg-primary">{{ Auth::user()->role ?? 'siswa' }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Terdaftar Sejak</div>
                    <div class="info-value">{{ Auth::user()->created_at ? Auth::user()->created_at->format('d F Y') : '-' }}</div>
                </div>
            </div>

            @if(Auth::user()->siswa)
            <div class="info-section mt-4">
                <h5 class="section-title">
                    <i class="bx bx-graduation"></i> Data Siswa
                </h5>
                <div class="info-row">
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value">{{ Auth::user()->siswa->nama ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">NIS</div>
                    <div class="info-value">{{ Auth::user()->siswa->nis ?? '-' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Kelas</div>
                    <div class="info-value">{{ Auth::user()->siswa->kelas->nama_kelas ?? '-' }}</div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ================= MODAL EDIT PROFIL ================= --}}
<div class="modal fade" id="editProfilModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content simple-modal">
            <div class="modal-header simple-modal-header">
                <h5 class="modal-title">Edit Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('siswa.profil.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="simple-input" value="{{ Auth::user()->name }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="simple-input" value="{{ Auth::user()->email }}">
                        <div class="form-hint">Biarkan kosong jika tidak ingin mengubah</div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Password Baru</label>
                        <div class="password-wrapper">
                            <input type="password" name="password" id="editPassword" class="simple-input" placeholder="Kosongkan jika tidak diubah">
                            <span class="password-toggle" onclick="togglePassword('editPassword')">
                                <i class="bx bx-hide"></i>
                            </span>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <div class="password-wrapper">
                            <input type="password" name="password_confirmation" id="editPasswordConfirm" class="simple-input" placeholder="Konfirmasi password baru">
                            <span class="password-toggle" onclick="togglePassword('editPasswordConfirm')">
                                <i class="bx bx-hide"></i>
                            </span>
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

<style>
    .profil-siswa { padding: 0; }
    .simple-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
    .simple-title h3 { font-size: 20px; font-weight: 600; margin: 0 0 4px 0; color: #1e293b; }
    .simple-title p { font-size: 13px; color: #64748b; margin: 0; }
    .simple-btn-outline { background: #f1f5f9; border: 1px solid #e2e8f0; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 500; color: #475569; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s; }
    .simple-btn-outline:hover { background: #e2e8f0; }

    .premium-card { background: white; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; }
    .premium-card-body { padding: 24px; }

    .profil-header {
        display: flex;
        align-items: center;
        gap: 20px;
        padding-bottom: 20px;
        margin-bottom: 20px;
        border-bottom: 1px solid #eef2ff;
    }
    .avatar-large i { font-size: 80px; color: #0EA5E9; }
    .profil-info-header h4 { font-size: 18px; font-weight: 700; margin: 0 0 4px 0; color: #1e293b; }

    .section-title {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .section-title i { color: #0EA5E9; font-size: 18px; }

    .info-row {
        display: flex;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .info-label { width: 140px; font-size: 12px; font-weight: 600; color: #64748b; flex-shrink: 0; }
    .info-value { flex: 1; font-size: 13px; color: #1e293b; }

    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-label { font-size: 12px; font-weight: 600; color: #334155; margin: 0; }
    .simple-input { padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 13px; width: 100%; }
    .simple-input:focus { border-color: #0EA5E9; box-shadow: 0 0 0 3px rgba(14,165,233,0.1); }
    .password-wrapper { position: relative; }
    .password-wrapper .simple-input { padding-right: 40px; }
    .password-toggle { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #94a3b8; }
    .password-toggle:hover { color: #0EA5E9; }
    .form-hint { font-size: 11px; color: #94a3b8; margin-top: 4px; }

    .simple-modal { border-radius: 16px; border: none; }
    .simple-modal-header { background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 18px 24px; }
    .simple-modal-header .modal-title { font-size: 16px; font-weight: 600; }
    .simple-modal-footer { padding: 16px 24px; border-top: 1px solid #e2e8f0; gap: 10px; }

    .simple-btn-secondary { background: #f1f5f9; border: 1px solid #e2e8f0; padding: 8px 20px; border-radius: 8px; font-size: 13px; font-weight: 500; cursor: pointer; color: #475569; }
    .simple-btn-secondary:hover { background: #e2e8f0; }
    .simple-btn-primary { background: #0EA5E9; color: white; border: none; padding: 8px 24px; border-radius: 8px; font-size: 13px; font-weight: 500; cursor: pointer; }
    .simple-btn-primary:hover { background: #0284C7; }

    @media (max-width: 768px) {
        .profil-header { flex-direction: column; text-align: center; }
        .info-row { flex-direction: column; gap: 6px; }
        .info-label { width: 100%; }
        .simple-header { flex-direction: column; align-items: flex-start; }
    }
</style>

<script>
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

@endsection