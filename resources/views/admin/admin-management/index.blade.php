@extends('layouts.admin')

@section('title', 'Kelola Admin')

@section('content')

<div class="admin-management">
    <div class="simple-header">
        <div class="simple-title">
            <h3>👨‍💼 Kelola Admin</h3>
            <p>Kelola akun administrator sistem</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.admin-management.create') }}" class="simple-btn-primary">
                <i class="bx bx-plus-circle"></i> Tambah Admin
            </a>
        </div>
    </div>

    <div class="premium-card">
        <div class="premium-card-header">
            <h5 class="mb-0 fw-semibold">
                <i class="bx bx-user-check me-2" style="color: #0EA5E9;"></i> Daftar Administrator
            </h5>
        </div>

        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Dibuat Pada</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $index => $admin)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>{{ $admin->created_at ? $admin->created_at->format('d M Y') : '-' }}</td>
                            <td class="text-center">
                                <div class="action-buttons">
                                    <a href="{{ route('admin.admin-management.edit', $admin->id) }}" class="action-btn edit-btn" title="Edit">
                                        <i class="bx bx-edit-alt"></i>
                                    </a>
                                    <button type="button" class="action-btn reset-btn" title="Reset Password" data-bs-toggle="modal" data-bs-target="#resetModal" data-id="{{ $admin->id }}" data-name="{{ $admin->name }}">
                                        <i class="bx bx-key"></i>
                                    </button>
                                    @if($admin->id !== auth()->id())
                                        <button type="button" class="action-btn delete-btn" title="Hapus" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{ $admin->id }}" data-name="{{ $admin->name }}">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="5" class="empty-simple text-center">
                                <i class="bx bx-folder-open"></i>
                                <p>Belum ada data admin</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL RESET PASSWORD --}}
<div class="modal fade" id="resetModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bx bx-key" style="font-size: 48px; color: #f59e0b;"></i>
                <h6 class="mt-3">Reset password administrator?</h6>
                <p class="text-muted" id="resetMessage">Password akan direset menjadi <strong>password</strong></p>
                <p class="text-muted small">Administrator dapat mengubah password setelah login.</p>
            </div>
            <div class="modal-footer">
                <form id="resetForm" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="button" class="btn-secondary-modal" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-warning-modal">Reset Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- MODAL HAPUS --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bx bx-trash" style="font-size: 48px; color: #ef4444;"></i>
                <h6 class="mt-3">Yakin ingin menghapus?</h6>
                <p class="text-muted" id="deleteName">-</p>
                <p class="text-danger small">Data yang dihapus tidak dapat dikembalikan!</p>
            </div>
            <div class="modal-footer">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn-secondary-modal" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-danger-modal">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .admin-management { padding: 0; }
    .simple-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px; }
    .simple-title h3 { font-size: 20px; font-weight: 600; margin: 0 0 4px 0; color: #1e293b; }
    .simple-title p { font-size: 13px; color: #64748b; margin: 0; }
    .simple-btn-primary { background: #0EA5E9; color: white; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 500; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s; }
    .simple-btn-primary:hover { background: #0284C7; transform: translateY(-1px); color: white; }
    
    .premium-card { background: white; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; }
    .premium-card-header { padding: 16px 24px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
    
    .premium-table { width: 100%; border-collapse: collapse; }
    .premium-table thead th { text-align: left; padding: 14px 16px; background: #f8fafc; font-weight: 600; color: #475569; font-size: 13px; border-bottom: 1px solid #e2e8f0; }
    .premium-table tbody td { padding: 12px 16px; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 13px; vertical-align: middle; }
    
    .action-buttons { display: flex; gap: 8px; justify-content: center; }
    .action-btn { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.2s; border: none; cursor: pointer; }
    .edit-btn { background: #E0F2FE; color: #0EA5E9; }
    .edit-btn:hover { background: #0EA5E9; color: white; transform: translateY(-2px); }
    .reset-btn { background: #fef3c7; color: #d97706; }
    .reset-btn:hover { background: #d97706; color: white; transform: translateY(-2px); }
    .delete-btn { background: #fee2e2; color: #dc2626; }
    .delete-btn:hover { background: #dc2626; color: white; transform: translateY(-2px); }
    
    .btn-secondary-modal { background: #f1f5f9; border: 1px solid #e2e8f0; padding: 8px 20px; border-radius: 8px; font-size: 13px; font-weight: 500; cursor: pointer; }
    .btn-warning-modal { background: #f59e0b; border: none; padding: 8px 20px; border-radius: 8px; font-size: 13px; font-weight: 500; color: white; cursor: pointer; }
    .btn-danger-modal { background: #ef4444; border: none; padding: 8px 20px; border-radius: 8px; font-size: 13px; font-weight: 500; color: white; cursor: pointer; }
    
    .empty-simple { text-align: center; padding: 60px 20px; color: #94a3b8; }
    .empty-simple i { font-size: 64px; margin-bottom: 16px; display: block; }
    
    @media (max-width: 768px) {
        .simple-header { flex-direction: column; align-items: flex-start; }
        .action-buttons { gap: 4px; }
        .premium-table thead th, .premium-table tbody td { font-size: 11px; padding: 8px 10px; }
    }
</style>

<script>
    // Reset Password Modal
    const resetModal = document.getElementById('resetModal');
    if (resetModal) {
        resetModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            const form = resetModal.querySelector('#resetForm');
            // 🔄 PERBAIKAN: Kirim id dengan benar ke route
            form.action = "{{ route('admin.admin-management.reset-password', ':id') }}".replace(':id', id);
            document.getElementById('resetMessage').innerHTML = `Password akan direset menjadi <strong>password</strong> untuk akun <strong>${name}</strong>`;
        });
    }
    
    // Delete Modal
    const deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            const form = deleteModal.querySelector('#deleteForm');
            // 🔄 PERBAIKAN: Kirim id dengan benar ke route
            form.action = "{{ route('admin.admin-management.destroy', ':id') }}".replace(':id', id);
            document.getElementById('deleteName').innerHTML = `Admin: <strong>${name}</strong>`;
        });
    }
</script>

@endsection