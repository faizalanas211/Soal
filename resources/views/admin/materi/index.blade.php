@extends('layouts.admin')

@section('title', 'Materi Belajar')

@section('content')

<div class="materi-admin">
    <div class="simple-header">
        <div class="simple-title">
            <h3>Materi Belajar</h3>
            <p>Kelola materi belajar untuk siswa</p>
        </div>
        <a href="{{ route('admin.materi.create') }}" class="simple-btn-primary">
            <i class="bx bx-plus"></i> Tambah Materi
        </a>
    </div>

    @if(session('success'))
        <div class="simple-alert success">
            <i class="bx bx-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="cards-grid">
        @forelse($materis as $materi)
            <div class="materi-card">
                <div class="card-gradient" style="background: {{ $materi->is_active ? 'linear-gradient(90deg, #0EA5E9, #3B82F6)' : 'linear-gradient(90deg, #94a3b8, #64748b)' }};"></div>
                
                <div class="card-body-custom">
                    <div class="card-header-custom">
                        <span class="mapel-badge">{{ $materi->mapel->nama_mapel ?? 'Mata Pelajaran' }}</span>
                        <span class="urutan-badge">Urutan: {{ $materi->urutan }}</span>
                    </div>

                    <h5 class="card-title">{{ $materi->judul }}</h5>
                    <p class="card-desc">{{ Str::limit(strip_tags($materi->deskripsi ?: $materi->konten), 100) }}</p>
                    
                    <div class="card-stats">
                        <div class="stat-item">
                            <i class="bx bx-calendar"></i>
                            <span>{{ $materi->created_at ? $materi->created_at->format('d M Y') : '-' }}</span>
                        </div>
                        <div class="stat-item">
                            <i class="bx bx-file"></i>
                            <span>{{ $materi->file ? 'Ada File' : 'Tidak Ada File' }}</span>
                        </div>
                    </div>

                    <div class="status-section">
                        <form action="{{ route('admin.materi.toggle-status', $materi->id) }}" method="POST" class="toggle-status-form">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="status-badge {{ $materi->is_active ? 'status-active' : 'status-inactive' }}">
                                {{ $materi->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </button>
                        </form>
                    </div>

                    <div class="card-action">
                        <a href="{{ route('admin.materi.show', $materi->id) }}" class="btn-view" title="Lihat">
                            <i class="bx bx-show-alt"></i> Lihat
                        </a>
                        <a href="{{ route('admin.materi.edit', $materi->id) }}" class="btn-edit" title="Edit">
                            <i class="bx bx-edit-alt"></i> Edit
                        </a>
                        <form action="{{ route('admin.materi.destroy', $materi->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Yakin hapus materi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" title="Hapus">
                                <i class="bx bx-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="bx bx-folder-open"></i>
                <h6>Belum Ada Materi</h6>
                <p>Belum ada materi yang ditambahkan</p>
                <a href="{{ route('admin.materi.create') }}" class="btn-link-custom">Tambah materi sekarang</a>
            </div>
        @endforelse
    </div>
</div>

<style>
    /* ========== MATERI ADMIN STYLE ========== */
    .materi-admin {
        padding: 0;
    }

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
        transform: translateY(-1px);
    }

    .simple-alert {
        background: #f0fdf4;
        border-left: 3px solid #22c55e;
        padding: 12px 16px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #166534;
    }

    /* Cards Grid */
    .cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
        gap: 24px;
    }

    /* Materi Card */
    .materi-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s ease;
        position: relative;
    }

    .materi-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
    }

    .card-gradient {
        height: 5px;
        width: 100%;
    }

    .card-body-custom {
        padding: 20px;
    }

    .card-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 8px;
    }

    .mapel-badge {
        background: #E0F2FE;
        color: #0284C7;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 600;
    }

    .urutan-badge {
        font-size: 11px;
        color: #94a3b8;
        background: #f1f5f9;
        padding: 4px 10px;
        border-radius: 20px;
    }

    .card-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.4;
    }

    .card-desc {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 14px;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .card-stats {
        display: flex;
        gap: 16px;
        margin-bottom: 14px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        color: #94a3b8;
    }

    .stat-item i {
        font-size: 14px;
        color: #0EA5E9;
    }

    .status-section {
        margin-bottom: 16px;
        text-align: center;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 20px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        width: 100%;
    }

    .status-active {
        background: #dcfce7;
        color: #16a34a;
    }

    .status-active:hover {
        background: #16a34a;
        color: white;
    }

    .status-inactive {
        background: #fee2e2;
        color: #dc2626;
    }

    .status-inactive:hover {
        background: #dc2626;
        color: white;
    }

    /* Card Action */
    .card-action {
        display: flex;
        gap: 8px;
        justify-content: center;
    }

    .btn-view, .btn-edit, .btn-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        background: none;
        border: 1px solid #e2e8f0;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        cursor: pointer;
        color: #475569;
        text-decoration: none;
        transition: all 0.2s;
        flex: 1;
    }

    .btn-view:hover {
        background: #0EA5E9;
        border-color: #0EA5E9;
        color: white;
    }

    .btn-edit:hover {
        background: #f59e0b;
        border-color: #f59e0b;
        color: white;
    }

    .btn-delete:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
    }

    .delete-form {
        display: block;
        flex: 1;
    }

    .delete-form button {
        width: 100%;
    }

    /* Empty State */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
    }

    .empty-state i {
        font-size: 64px;
        color: #cbd5e1;
        margin-bottom: 16px;
        display: block;
    }

    .empty-state h6 {
        font-size: 16px;
        color: #475569;
        margin-bottom: 8px;
    }

    .empty-state p {
        font-size: 13px;
        color: #94a3b8;
        margin-bottom: 20px;
    }

    .btn-link-custom {
        background: #0EA5E9;
        color: white;
        padding: 10px 24px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        display: inline-block;
        transition: all 0.2s;
    }

    .btn-link-custom:hover {
        background: #0284C7;
        transform: translateY(-2px);
        color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .simple-header {
            flex-direction: column;
            align-items: flex-start;
        }
        .cards-grid {
            grid-template-columns: 1fr;
        }
        .card-action {
            flex-direction: column;
        }
        .btn-view, .btn-edit, .btn-delete {
            width: 100%;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusForms = document.querySelectorAll('.toggle-status-form');
    statusForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const btn = this.querySelector('.status-badge');
            const currentStatus = btn.innerText.trim();
            const newStatus = currentStatus === 'Aktif' ? 'nonaktifkan' : 'aktifkan';
            if (!confirm(`Yakin ingin ${newStatus} materi ini?`)) {
                e.preventDefault();
            }
        });
    });
});
</script>

@endsection