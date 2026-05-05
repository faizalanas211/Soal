<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
    id="layout-navbar" style="background: linear-gradient(135deg, #0EA5E9 0%, #3B82F6 100%); border-radius: 20px; margin: 12px 20px; padding: 8px 24px;">
    
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)" style="color: white;">
            <i class="bx bx-menu bx-sm"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center justify-content-between w-100" id="navbar-collapse">
        
        {{-- LEFT SIDE - GREETING & DATE --}}
        <div class="navbar-greeting">
            <div class="greeting-text">
                <span class="greeting-time" style="color: rgba(255,255,255,0.9); font-size: 14px;">
                    <i class="bx bx-calendar-alt me-1" style="color: white;"></i>
                    <span id="currentDate"></span>
                </span>
                
            </div>
        </div>

        {{-- RIGHT SIDE - JAM & LOGOUT --}}
        <ul class="navbar-nav flex-row align-items-center ms-auto" style="gap: 12px;">
            
            {{-- Jam Digital --}}
            <li class="nav-item">
                <div class="digital-clock" style="background: rgba(255,255,255,0.15); padding: 8px 16px; border-radius: 40px; color: white; font-weight: 600; font-size: 14px;">
                    <i class="bx bx-time-five me-1"></i>
                    <span id="currentTime"></span>
                </div>
            </li>

            {{-- Tombol Logout --}}
            <li class="nav-item">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                
            </li>
        </ul>
    </div>
</nav>

<script>
    // Update Jam Digital
    function updateClock() {
        const now = new Date();
        const hours = now.getHours().toString().padStart(2, '0');
        const minutes = now.getMinutes().toString().padStart(2, '0');
        const seconds = now.getSeconds().toString().padStart(2, '0');
        const timeString = `${hours}:${minutes}:${seconds}`;
        
        // Format tanggal
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const dayName = days[now.getDay()];
        const date = now.getDate();
        const month = months[now.getMonth()];
        const year = now.getFullYear();
        const dateString = `${dayName}, ${date} ${month} ${year}`;
        
        document.getElementById('currentTime').innerHTML = timeString;
        document.getElementById('currentDate').innerHTML = dateString;
    }
    
    setInterval(updateClock, 1000);
    updateClock();
</script>

{{-- Flash Messages --}}
@if(session('success'))
<div id="flash-success"
    class="alert alert-success position-fixed top-0 start-50 translate-middle-x mt-3 px-4 py-2 shadow"
    role="alert"
    style="min-width:260px; z-index:1050; border-radius:8px; opacity:1; transition:opacity .6s; background: #dcfce7; border: none; color: #16a34a;">
    <i class="bx bx-check-circle me-2"></i> {{ session('success') }}
</div>
<script>
    setTimeout(function() {
        const alertBox = document.getElementById('flash-success');
        if (alertBox) {
            alertBox.style.opacity = "0";  
            setTimeout(() => alertBox.remove(), 600); 
        }
    }, 2500); 
</script>
@endif

@if(session('error'))
<div id="flash-error"
    class="alert alert-danger position-fixed top-0 start-50 translate-middle-x mt-3 px-4 py-2 shadow"
    role="alert"
    style="min-width:260px; z-index:1050; border-radius:8px; opacity:1; transition:opacity .6s; background: #fee2e2; border: none; color: #dc2626;">
    <i class="bx bx-x-circle me-2"></i> {{ session('error') }}
</div>
<script>
    setTimeout(function() {
        const alertBox = document.getElementById('flash-error');
        if (alertBox) {
            alertBox.style.opacity = "0";   
            setTimeout(() => alertBox.remove(), 600); 
        }
    }, 2500); 
</script>
@endif

<style>
    .layout-navbar {
        transition: all 0.3s ease;
    }
    
    .digital-clock {
        font-family: monospace;
        letter-spacing: 1px;
    }
    
    @media (max-width: 768px) {
        .layout-navbar {
            margin: 8px 12px;
            padding: 8px 16px;
        }
        .greeting-text h5 {
            font-size: 14px;
        }
        .digital-clock {
            display: none;
        }
    }
</style>