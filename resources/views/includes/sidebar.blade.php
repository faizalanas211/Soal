<aside id="layout-menu" class="layout-menu menu-vertical premium-sidebar">

<style>
.premium-sidebar {
    background: linear-gradient(165deg, #e8f4f8 0%, #d4eaf5 30%, #b8ddf2 70%, #e0f0f8 100%);
    border-radius: 0 32px 32px 0;
    box-shadow: 8px 0 32px rgba(0, 0, 0, 0.06);
    display: flex;
    flex-direction: column;
    position: relative;
    overflow-x: hidden;
    height: 100vh;
}

/* Top header gradient line */
.premium-sidebar::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #0EA5E9, #38BDF8, #7DD3FC, #E0F2FE);
    z-index: 10;
}

/* Right side subtle accent */
.premium-sidebar::after {
    content: '';
    position: absolute;
    top: 15%;
    right: 0;
    width: 3px;
    height: 70%;
    background: linear-gradient(180deg, transparent, #0EA5E9, #38BDF8, #7DD3FC, transparent);
    border-radius: 3px;
    opacity: 0.4;
}

/* MENU STYLING */
.premium-sidebar .menu-inner {
    padding: 0 16px;
    flex: 1;
    list-style: none;
}

.premium-sidebar .menu-link {
    border-radius: 16px;
    padding: 12px 16px;
    font-weight: 500;
    transition: all 0.3s ease;
    color: #2c5f8a;
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    text-decoration: none;
    margin: 2px 0;
}

.premium-sidebar .menu-link i {
    font-size: 20px;
    transition: all 0.3s ease;
    color: #2c7da0;
}

.premium-sidebar .menu-item.active > .menu-link {
    background: linear-gradient(135deg, #0EA5E9, #3B82F6);
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
}

.premium-sidebar .menu-item.active > .menu-link i {
    color: #ffffff !important;
}

.premium-sidebar .menu-link:hover {
    background: #ffffffcc;
    color: #0284C7 !important;
    transform: translateX(4px);
}

.premium-sidebar .menu-link:hover i {
    color: #0EA5E9 !important;
}

/* MENU HEADER */
.premium-sidebar .menu-header {
    padding: 24px 16px 8px 16px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    color: #0EA5E9;
    text-transform: uppercase;
    position: relative;
    display: block;
}

.premium-sidebar .menu-header::after {
    content: '';
    position: absolute;
    bottom: 4px;
    left: 16px;
    width: 30px;
    height: 2px;
    background: linear-gradient(90deg, #0EA5E9, #7DD3FC);
    border-radius: 2px;
}

/* APP BRAND */
.premium-sidebar .app-brand {
    padding: 24px 16px 20px 16px;
    text-align: center;
    border-bottom: 1px solid #bcdff0;
    margin-bottom: 12px;
}

.app-brand-logo {
    background: linear-gradient(135deg, #0EA5E9, #3B82F6);
    width: 50px;
    height: 50px;
    border-radius: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 12px auto;
    box-shadow: 0 8px 20px rgba(14, 165, 233, 0.25);
}

.app-brand-logo i {
    font-size: 28px;
    color: white;
}

.app-brand-text {
    font-size: 16px;
    font-weight: 800;
    background: linear-gradient(135deg, #0284C7, #0EA5E9);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: 0.5px;
    display: block;
    white-space: nowrap;
}

.app-brand-sub {
    font-size: 9px;
    color: #0284C7;
    margin-top: 6px;
    font-weight: 500;
    display: block;
    text-align: center;
    word-break: keep-all;
    white-space: normal;
    line-height: 1.3;
    padding: 0 8px;
}

/* SIDEBAR PROFILE */
.sidebar-profile {
    margin: 16px;
    padding: 12px 14px;
    border-radius: 20px;
    background: #ffffffcc;
    backdrop-filter: blur(4px);
    border: 1px solid #bcdff0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: all 0.3s ease;
}

.sidebar-profile:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(14, 165, 233, 0.12);
    border-color: #7DD3FC;
    background: #ffffff;
}

.profile-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.profile-img {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
    cursor: pointer;
    border: 2px solid #7DD3FC;
    transition: all 0.3s ease;
}

.profile-img:hover {
    transform: scale(1.03);
    border-color: #0EA5E9;
}

.profile-info .profile-name {
    font-weight: 700;
    font-size: 14px;
    color: #2c5f8a;
    line-height: 1.3;
}

.profile-info .profile-role {
    font-size: 11px;
    color: #0EA5E9;
    font-weight: 600;
    background: #E0F2FE;
    padding: 2px 10px;
    border-radius: 20px;
    display: inline-block;
    margin-top: 4px;
}

.logout-btn {
    width: 34px;
    height: 34px;
    border-radius: 12px;
    background: #E0F2FE;
    border: 1px solid #bcdff0;
    color: #0EA5E9;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.logout-btn:hover {
    background: linear-gradient(135deg, #0EA5E9, #3B82F6);
    color: white;
    border-color: transparent;
    transform: scale(1.05);
}

/* ANIMATIONS */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-16px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.premium-sidebar .menu-item {
    animation: slideIn 0.25s ease forwards;
    opacity: 0;
    list-style: none;
}

.premium-sidebar .menu-item:nth-child(1) { animation-delay: 0.02s; }
.premium-sidebar .menu-item:nth-child(2) { animation-delay: 0.04s; }
.premium-sidebar .menu-item:nth-child(3) { animation-delay: 0.06s; }
.premium-sidebar .menu-item:nth-child(4) { animation-delay: 0.08s; }
.premium-sidebar .menu-item:nth-child(5) { animation-delay: 0.10s; }
.premium-sidebar .menu-item:nth-child(6) { animation-delay: 0.12s; }
.premium-sidebar .menu-item:nth-child(7) { animation-delay: 0.14s; }
.premium-sidebar .menu-item:nth-child(8) { animation-delay: 0.16s; }
.premium-sidebar .menu-item:nth-child(9) { animation-delay: 0.18s; }
.premium-sidebar .menu-item:nth-child(10) { animation-delay: 0.20s; }
.premium-sidebar .menu-item:nth-child(11) { animation-delay: 0.22s; }
.premium-sidebar .menu-item:nth-child(12) { animation-delay: 0.24s; }

/* SCROLLBAR */
.premium-sidebar::-webkit-scrollbar {
    width: 4px;
}

.premium-sidebar::-webkit-scrollbar-track {
    background: #E0F2FE;
    border-radius: 10px;
}

.premium-sidebar::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #0EA5E9, #7DD3FC);
    border-radius: 10px;
}

/* BADGE */
.menu-badge {
    background: #0EA5E9;
    color: white;
    font-size: 10px;
    font-weight: bold;
    padding: 2px 8px;
    border-radius: 20px;
    margin-left: auto;
    box-shadow: 0 2px 4px rgba(14, 165, 233, 0.3);
}

/* MODAL CLOSE BUTTON FIX */
.modal-header .btn-close {
    background-color: white;
    opacity: 0.8;
    border-radius: 50%;
    padding: 8px;
    margin: -8px -8px -8px auto;
}

.modal-header .btn-close:hover {
    opacity: 1;
    background-color: white;
    transform: scale(1.1);
}
</style>

{{-- APP BRAND --}}
<div class="app-brand">
    <div class="app-brand-logo">
        <i class="bx bxs-graduation"></i>
    </div>
    <div class="app-brand-text">Sistem Ujian Siswa</div>
    
</div>

<ul class="menu-inner">

    {{-- DASHBOARD --}}
    <li class="menu-item {{ Request::is('dashboard-admin') ? 'active' : '' }}">
        <a href="{{ route('dashboard.admin') }}" class="menu-link">
            <i class="menu-icon bx bxs-dashboard"></i>
            <div>Dashboard</div>
        </a>
    </li>

    {{-- DATA MASTER --}}
    <li class="menu-header">
        <span class="menu-header-text">📁 DATA MASTER</span>
    </li>

    <li class="menu-item {{ Request::is('admin/kelas*') ? 'active' : '' }}">
        <a href="{{ route('admin.kelas.index') }}" class="menu-link">
            <i class="menu-icon bx bx-buildings"></i>
            <div>Data Kelas</div>
        </a>
    </li>

    {{-- MATA PELAJARAN - Pakai segment URL --}}
    <li class="menu-item {{ Request::segment(2) == 'mapel' && Request::segment(3) != 'ulangan' ? 'active' : '' }}">
        <a href="{{ route('admin.mapel.index') }}" class="menu-link">
            <i class="menu-icon bx bx-book"></i>
            <div>Mata Pelajaran</div>
        </a>
    </li>

    {{-- DAFTAR SISWA - REVISI: pakai segment biar gak kena daftar-ujian --}}
    <li class="menu-item {{ Request::segment(2) == 'daftar' && Request::segment(2) != 'daftar-ujian' ? 'active' : '' }}">
        <a href="{{ route('admin.daftar.index') }}" class="menu-link">
            <i class="menu-icon bx bx-user"></i>
            <div>Daftar Siswa</div>
        </a>
    </li>
    <li class="menu-item">
    <a href="{{ route('admin.admin-management.index') }}" class="menu-link">
        <i class="menu-icon bx bx-user-plus"></i>
        <div>Kelola Admin</div>
    </a>
    </li>


    {{-- AKADEMIK --}}
    <li class="menu-header">
        <span class="menu-header-text">📚 AKADEMIK</span>
    </li>

    {{-- MATERI BELAJAR --}}
    <li class="menu-item {{ Request::is('admin/materi*') ? 'active' : '' }}">
        <a href="{{ route('admin.materi.index') }}" class="menu-link">
            <i class="menu-icon bx bx-book-open"></i>
            <div>Materi Belajar</div>
        </a>
    </li>

    {{-- DAFTAR UJIAN - Pakai segment URL --}}
    <li class="menu-item {{ Request::segment(2) == 'daftar-ujian' || Request::segment(2) == 'ulangan' || Request::segment(3) == 'ulangan' ? 'active' : '' }}">
        <a href="{{ route('admin.ulangan.index') }}" class="menu-link">
            <i class="menu-icon bx bx-edit-alt"></i>
            <div>Daftar Ujian</div>
        </a>
    </li>

    {{-- RIWAYAT ULANGAN - TAMBAHAN BARU --}}
    <li class="menu-item {{ Request::is('admin/riwayat-ulangan*') ? 'active' : '' }}">
        <a href="{{ route('admin.ulangan.riwayat') }}" class="menu-link">
            <i class="menu-icon bx bx-history"></i>
            <div>Riwayat Ulangan</div>
        </a>
    </li>

</ul>

{{-- SIDEBAR PROFILE --}}
@php
$user = auth()->user();
$pegawai = $user ? $user->pegawai : null;
$userName = $user ? $user->name : 'Pengguna';
$userRole = $user ? ucfirst($user->role) : 'Administrator';
$userFoto = ($pegawai && $pegawai->foto) ? asset('storage/'.$pegawai->foto) : asset('admin/img/avatars/1.png');
@endphp

<div class="sidebar-profile">
    <div class="profile-left">
        <img src="{{ $userFoto }}"
             class="profile-img"
             data-bs-toggle="modal"
             data-bs-target="#profileModal"
             style="cursor: pointer;">
        <div class="profile-info">
            <div class="profile-name">{{ $userName }}</div>
            <div class="profile-role">{{ $userRole }}</div>
        </div>
    </div>
    <button class="logout-btn" data-bs-toggle="modal" data-bs-target="#profileModal" title="Profil">
        <i class="bx bx-user-circle"></i>
    </button>
</div>

</aside>

{{-- MODAL PROFILE --}}
<div class="modal fade" id="profileModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #0EA5E9, #3B82F6); border: none; padding: 20px 24px;">
                <h5 class="modal-title fw-bold text-white">
                    <i class="bx bx-user-circle me-2"></i>Profil Akun
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center" style="padding: 32px;">
                <img src="{{ $userFoto }}"
                     style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 4px solid #bcdff0; margin-bottom: 16px;">
                
                <h5 class="fw-bold mb-1" style="color: #2c5f8a;">{{ $userName }}</h5>
                <p class="text-muted mb-4">{{ $userRole }}</p>

                <hr style="margin: 24px 0;">

                @if($pegawai)
                <div class="text-start mb-3">
                    <p class="mb-1"><strong>NIP:</strong> {{ $pegawai->nip ?? '-' }}</p>
                    <p class="mb-1"><strong>Jabatan:</strong> {{ $pegawai->jabatan ?? '-' }}</p>
                    <p class="mb-0"><strong>Status:</strong> <span class="badge bg-success">Aktif</span></p>
                </div>
                <hr style="margin: 16px 0;">
                @endif

                <button class="btn w-100" 
                    style="background: linear-gradient(135deg, #0EA5E9, #3B82F6); color: white; border: none; padding: 12px; border-radius: 14px; font-weight: 600;" 
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="bx bx-log-out me-1"></i> Logout
                </button>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</div>