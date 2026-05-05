<aside id="layout-menu" class="layout-menu menu-vertical premium-sidebar">
    <div class="app-brand demo">
        <a href="{{ route('dashboard.siswa') }}" class="app-brand-link">
            <span class="app-brand-text demo menu-text fw-bolder ms-2">
                Ulangan Harian
            </span>
        </a>

        <a href="javascript:void(0);"
           class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        <!-- ================= DASHBOARD ================= -->
        <li class="menu-item {{ Request::is('dashboard-siswa') ? 'active' : '' }}">
            <a href="{{ route('dashboard.siswa') }}" class="menu-link">
                <i class="menu-icon bx bxs-dashboard"></i>
                <div>Dashboard</div>
            </a>
        </li>

        <!-- ================= MATERI ================= -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Materi</span>
        </li>

        <!-- DAFTAR MATERI -->
        <li class="menu-item {{ Request::is('siswa/materi*') ? 'active' : '' }}">
            <a href="{{ route('siswa.materi.index') }}" class="menu-link">
                <i class="menu-icon bx bx-book-open"></i>
                <div>Materi Belajar</div>
            </a>
        </li>

        <!-- ================= ULANGAN ================= -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Ulangan</span>
        </li>

        <!-- DAFTAR ULANGAN -->
        <li class="menu-item {{ Request::is('siswa/ulangan*') ? 'active' : '' }}">
            <a href="{{ route('siswa.ulangan.index') }}" class="menu-link">
                <i class="menu-icon bx bx-edit-alt"></i>
                <div>Daftar Ulangan</div>
            </a>
        </li>

        <!-- RIWAYAT ULANGAN -->
        <li class="menu-item {{ Request::is('siswa/riwayat*') ? 'active' : '' }}">
            <a href="{{ route('siswa.riwayat.index') }}" class="menu-link">
                <i class="menu-icon bx bx-time-five"></i>
                <div>Riwayat Ulangan</div>
            </a>
        </li>

        <!-- ================= AKUN ================= -->
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Akun</span>
        </li>

        <!-- PROFIL -->
        <li class="menu-item {{ Request::is('siswa/profil*') ? 'active' : '' }}">
            <a href="{{ route('siswa.profil.index') }}" class="menu-link">
                <i class="menu-icon bx bx-user"></i>
                <div>Profil Saya</div>
            </a>
        </li>

        <!-- LOGOUT -->
        <li class="menu-item">
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form-siswa').submit();"
               class="menu-link">
                <i class="menu-icon bx bx-log-out"></i>
                <div>Logout</div>
            </a>
        </li>

    </ul>
</aside>

<!-- FORM LOGOUT -->
<form id="logout-form-siswa" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>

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

.app-brand-link {
    text-decoration: none;
}

.app-brand-text {
    font-size: 18px;
    font-weight: 800;
    background: linear-gradient(135deg, #0284C7, #0EA5E9);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: 0.5px;
    display: block;
    white-space: nowrap;
}

.layout-menu-toggle {
    color: #2c5f8a;
    transition: all 0.3s;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
}

.layout-menu-toggle:hover {
    background: rgba(255,255,255,0.5);
    color: #0EA5E9;
}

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
</style>