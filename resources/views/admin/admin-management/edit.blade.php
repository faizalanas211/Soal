@extends('layouts.admin')

@section('title', 'Edit Admin')

@section('content')

<div class="admin-form">
    <div class="simple-header">
        <div class="simple-title">
            <h3>✏️ Edit Administrator</h3>
            <p>Ubah data akun administrator</p>
        </div>
        <a href="{{ route('admin.admin-management.index') }}" class="simple-btn-outline">
            <i class="bx bx-arrow-back"></i> Kembali
        </a>
    </div>

    <div class="premium-card">
        <div class="premium-card-body">
            <form method="POST" action="{{ route('admin.admin-management.update', $admin->id) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $admin->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $admin->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password Baru</label>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary-custom">
                        <i class="bx bx-save"></i> Update
                    </button>
                    <a href="{{ route('admin.admin-management.index') }}" class="btn-secondary-custom">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .admin-form { padding: 0; }
    .simple-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
    .simple-title h3 { font-size: 20px; font-weight: 600; margin: 0 0 4px 0; color: #1e293b; }
    .simple-title p { font-size: 13px; color: #64748b; margin: 0; }
    .simple-btn-outline { background: #f1f5f9; border: 1px solid #e2e8f0; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 500; color: #475569; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s; }
    .simple-btn-outline:hover { background: #e2e8f0; }
    
    .premium-card { background: white; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; }
    .premium-card-body { padding: 24px; }
    
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-size: 13px; font-weight: 600; color: #1e293b; margin-bottom: 6px; }
    .form-control { width: 100%; padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 13px; transition: all 0.2s; }
    .form-control:focus { outline: none; border-color: #0EA5E9; box-shadow: 0 0 0 3px rgba(14,165,233,0.1); }
    .form-control.is-invalid { border-color: #dc2626; }
    .invalid-feedback { font-size: 11px; color: #dc2626; margin-top: 4px; }
    
    .form-actions { display: flex; gap: 12px; margin-top: 28px; padding-top: 20px; border-top: 1px solid #eef2ff; }
    .btn-primary-custom { background: #0EA5E9; color: white; padding: 10px 24px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s; }
    .btn-primary-custom:hover { background: #0284C7; transform: translateY(-1px); }
    .btn-secondary-custom { background: #f1f5f9; border: 1px solid #e2e8f0; padding: 10px 24px; border-radius: 10px; font-size: 13px; font-weight: 500; color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s; }
    .btn-secondary-custom:hover { background: #e2e8f0; }
    
    @media (max-width: 768px) {
        .simple-header { flex-direction: column; align-items: flex-start; }
        .form-actions { flex-direction: column; }
        .form-actions a, .form-actions button { text-align: center; justify-content: center; }
    }
</style>

@endsection