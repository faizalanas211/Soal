@extends('layouts.admin')

@section('breadcrumb')
<li class="breadcrumb-item">
    <a href="{{ route('admin.daftar.index') }}">Daftar Siswa</a>
</li>
<li class="breadcrumb-item active">
    Tambah Siswa
</li>
@endsection

@section('content')

<div class="siswa-simple">
    {{-- HEADER --}}
    <div class="simple-header">
        <div class="simple-title">
            <h3>Tambah Siswa</h3>
            <p>Tambahkan data siswa baru beserta akun login</p>
        </div>
        <button class="simple-btn-outline" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="bx bx-upload"></i> Import Excel
        </button>
    </div>

    {{-- FORM CARD --}}
    <div class="simple-form-card">
        <form action="{{ route('admin.daftar.store') }}" method="POST">
            @csrf

            <div class="simple-form-body">
                {{-- NIS --}}
                <div class="form-group">
                    <label class="form-label">NIS <span class="required">*</span></label>
                    <input type="text"
                        name="nis"
                        class="simple-input @error('nis') is-invalid @enderror"
                        placeholder="Masukkan NIS"
                        value="{{ old('nis') }}">
                    @error('nis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- NAMA --}}
                <div class="form-group">
                    <label class="form-label">Nama Siswa <span class="required">*</span></label>
                    <input type="text"
                        name="nama"
                        class="simple-input @error('nama') is-invalid @enderror"
                        placeholder="Masukkan Nama Siswa"
                        value="{{ old('nama') }}">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- KELAS (Pakai ID dari master kelas) --}}
                <div class="form-group">
                    <label class="form-label">Kelas <span class="required">*</span></label>
                    <select name="kelas_id"
                        class="simple-select @error('kelas_id') is-invalid @enderror">
                        <option value="" disabled {{ old('kelas_id') ? '' : 'selected' }}>-- Pilih Kelas --</option>
                        @foreach($classes as $item)
                            <option value="{{ $item->id }}" {{ old('kelas_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kelas }} - {{ $item->jurusan }}
                            </option>
                        @endforeach
                    </select>
                    @error('kelas_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div class="form-group">
                    <label class="form-label">Password Awal <span class="required">*</span></label>
                    <div class="password-wrapper">
                        <input type="password"
                            name="password"
                            id="password"
                            class="simple-input @error('password') is-invalid @enderror"
                            placeholder="Password awal siswa">
                        <span class="password-toggle" id="togglePassword">
                            <i class="bx bx-hide"></i>
                        </span>
                    </div>
                    <div class="form-hint">
                        <i class="bx bx-info-circle"></i> Password default untuk login siswa
                    </div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="simple-form-footer">
                <a href="{{ route('admin.daftar.index') }}" class="simple-btn-secondary">
                    <i class="bx bx-arrow-back"></i> Kembali
                </a>
                <button type="submit" class="simple-btn-primary">
                    <i class="bx bx-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ================= MODAL IMPORT EXCEL ================= --}}
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content simple-modal">
            <div class="modal-header simple-modal-header">
                <h5 class="modal-title">Import Data Siswa (Excel)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.daftar.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="padding: 24px;">
                    <div class="form-group">
                        <label class="form-label">File Excel (.xlsx)</label>
                        <input type="file" name="file" class="simple-input" required accept=".xlsx, .xls">
                    </div>
                    <div class="import-guide">
                        <i class="bx bx-info-circle"></i>
                        <strong>Format kolom Excel:</strong>
                        <code>nis | nama | kelas_nama | password</code>
                        <span style="font-size: 11px; color: #64748b; margin-left: 8px;">
                            (kolom kelas_nama akan dicocokkan dengan nama_kelas di master)
                        </span>
                    </div>
                </div>
                <div class="modal-footer simple-modal-footer">
                    <button type="button" class="simple-btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="simple-btn-primary">
                        <i class="bx bx-upload"></i> Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('css')
<style>
    /* ========== SISWA SIMPLE STYLE ========== */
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

    .simple-btn-outline {
        background: white;
        border: 1px solid #e2e8f0;
        color: #475569;
        padding: 8px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
        cursor: pointer;
    }

    .simple-btn-outline:hover {
        border-color: #0EA5E9;
        color: #0EA5E9;
        background: #f0f9ff;
    }

    /* Form Card */
    .simple-form-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
    }

    .simple-form-body {
        padding: 24px;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-label {
        font-size: 13px;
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

    .simple-input.is-invalid {
        border-color: #ef4444;
    }

    .invalid-feedback {
        font-size: 11px;
        color: #ef4444;
        margin-top: 4px;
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

    /* Password Wrapper */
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

    .form-hint i {
        font-size: 12px;
    }

    /* Form Footer */
    .simple-form-footer {
        padding: 16px 24px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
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

    /* Import Guide */
    .import-guide {
        background: #f8fafc;
        padding: 12px;
        border-radius: 10px;
        font-size: 12px;
        color: #475569;
        margin-top: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .import-guide i {
        color: #0EA5E9;
        font-size: 16px;
    }

    .import-guide code {
        background: #e2e8f0;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11px;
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

    /* Responsive */
    @media (max-width: 768px) {
        .simple-form-body {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .simple-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .simple-form-footer {
            flex-direction: column-reverse;
        }

        .simple-form-footer .simple-btn-secondary,
        .simple-form-footer .simple-btn-primary {
            justify-content: center;
        }
    }
</style>
@endpush

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;

            const icon = this.querySelector('i');
            if (type === 'text') {
                icon.classList.remove('bx-hide');
                icon.classList.add('bx-show');
            } else {
                icon.classList.remove('bx-show');
                icon.classList.add('bx-hide');
            }
        });
    }
});
</script>
@endpush