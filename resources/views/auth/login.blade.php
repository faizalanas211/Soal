<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Ujian Digital | Login</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            /* BACKGROUND BIRU MUDA SEPERTI SIDEBAR */
            background: linear-gradient(165deg, #e8f4f8 0%, #d4eaf5 30%, #b8ddf2 70%, #e0f0f8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
        }

        /* background pattern halus */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(circle at 10% 30%, rgba(14,165,233,0.08) 2%, transparent 2.5%);
            background-size: 28px 28px;
            pointer-events: none;
            z-index: 0;
        }

        /* CARD UTAMA */
        .login-card {
            background: #ffffff;
            max-width: 520px;
            width: 100%;
            border-radius: 2rem;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.25), 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.2s ease;
            position: relative;
            z-index: 2;
        }

        /* HEADER - WARNA SEPERTI SIDEBAR (biru muda gradien) */
        .portal-header {
            background: linear-gradient(165deg, #e8f4f8 0%, #d4eaf5 30%, #b8ddf2 70%, #e0f0f8 100%);
            padding: 1.8rem 2rem 1.2rem 2rem;
            text-align: center;
            color: #2c5f8a;
        }

        .badge-ujian {
            display: inline-block;
            background: linear-gradient(135deg, #0EA5E9, #3B82F6);
            backdrop-filter: blur(4px);
            padding: 0.3rem 1rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 1rem;
            color: white;
        }

        .portal-header h1 {
            font-size: 1.7rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: #2c5f8a;
        }

        .portal-header .subhead {
            font-size: 0.85rem;
            opacity: 0.85;
            font-weight: 400;
            color: #2c7da0;
        }

        /* konten form */
        .login-content {
            padding: 2rem 2rem 2.2rem 2rem;
        }

        .welcome-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .welcome-desc {
            text-align: center;
            color: #4b5563;
            margin-bottom: 2rem;
            font-size: 0.9rem;
            border-left: 3px solid #e2e8f0;
            padding-left: 0.8rem;
            margin-left: auto;
            margin-right: auto;
            width: fit-content;
        }

        /* role toggle - WARNA AKTIF SEPERTI SIDEBAR (gradien biru langit) */
        .role-selector {
            display: flex;
            background: #f1f5f9;
            border-radius: 60px;
            padding: 0.3rem;
            margin-bottom: 2rem;
            gap: 0.4rem;
        }

        .role-option {
            flex: 1;
            text-align: center;
            padding: 0.65rem 0.5rem;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.9rem;
            background: transparent;
            color: #334155;
        }

        .role-option.active {
            background: linear-gradient(135deg, #0EA5E9, #3B82F6);
            color: white;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
        }

        .role-option i {
            margin-right: 6px;
            font-size: 0.9rem;
        }

        /* form group */
        .input-group-custom {
            margin-bottom: 1.5rem;
        }

        .input-group-custom label {
            display: block;
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
            color: #1e293b;
            letter-spacing: -0.2px;
        }

        .input-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon i {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            font-size: 1rem;
        }

        .input-icon input {
            width: 100%;
            padding: 0.85rem 1rem 0.85rem 2.5rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 1rem;
            font-size: 0.9rem;
            transition: all 0.2s;
            background: white;
            font-family: 'Inter', monospace;
        }

        .input-icon input:focus {
            outline: none;
            border-color: #0EA5E9;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
        }

        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-wrapper input {
            width: 100%;
            padding: 0.85rem 1rem 0.85rem 2.5rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 1rem;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .password-wrapper input:focus {
            outline: none;
            border-color: #0EA5E9;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            cursor: pointer;
            color: #94a3b8;
            font-size: 1rem;
            background: white;
            padding-left: 5px;
        }

        .toggle-password:hover {
            color: #0EA5E9;
        }

        .info-login {
            background: #f8fafc;
            padding: 0.8rem 1rem;
            border-radius: 1rem;
            font-size: 0.8rem;
            color: #475569;
            margin-bottom: 1.8rem;
            border-left: 4px solid #0EA5E9;
        }

        .info-login i {
            margin-right: 6px;
            color: #0EA5E9;
        }

        /* BUTTON LOGIN - GRADIEN SEPERTI SIDEBAR */
        .btn-login {
            background: linear-gradient(135deg, #0EA5E9, #3B82F6);
            border: none;
            width: 100%;
            padding: 0.9rem;
            border-radius: 1.2rem;
            font-weight: 700;
            font-size: 0.95rem;
            color: white;
            transition: all 0.2s;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 0.5rem;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #0284C7, #2563EB);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(14, 165, 233, 0.4);
        }

        .footer-note {
            text-align: center;
            font-size: 0.75rem;
            color: #6c757d;
            margin-top: 1.8rem;
            border-top: 1px solid #ecfdf5;
            padding-top: 1.5rem;
        }

        /* flash message */
        .flash-message {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            box-shadow: 0 12px 25px -8px rgba(0,0,0,0.2);
            border-radius: 50px;
            padding: 0.7rem 1.8rem;
            font-weight: 500;
            z-index: 1100;
            display: flex;
            align-items: center;
            gap: 10px;
            backdrop-filter: blur(8px);
            background: rgba(255,255,255,0.95);
            border-left: 5px solid;
            font-size: 0.9rem;
        }

        .flash-success {
            border-left-color: #10b981;
            color: #065f46;
        }

        .flash-error {
            border-left-color: #ef4444;
            color: #991b1b;
        }

        @media (max-width: 480px) {
            .login-content {
                padding: 1.5rem;
            }
            .portal-header h1 {
                font-size: 1.3rem;
            }
            .welcome-title {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="portal-header">
        <div class="badge-ujian">
            <i class="fas fa-laptop"></i>  Platform Terpercaya
        </div>
        <h1>Portal Ujian Digital</h1>
        <div class="subhead">Ujian harian, tengah semester, dan tryout dalam satu platform aman & terpercaya.</div>
    </div>

    <div class="login-content">
        <div class="welcome-title">
            Selamat Datang 🌟
        </div>
        <div class="welcome-desc">
            Silakan masuk untuk mengerjakan Ujian
        </div>

        <div class="role-selector" id="roleSelector">
            <div class="role-option active" data-role="student">
                <i class="fas fa-user-graduate"></i> Siswa
            </div>
            <div class="role-option" data-role="admin">
                <i class="fas fa-chalkboard-user"></i> Admin / Guru
            </div>
        </div>

        <form id="formAuthentication" action="{{ route('loginAction') }}" method="POST">
            @csrf
            <div class="input-group-custom">
                <label id="loginLabel">NIS / USERNAME (Admin/Guru)</label>
                <div class="input-icon">
                    <i class="fas fa-id-card"></i>
                    <input type="text" name="login" id="loginInput" placeholder="Masukkan NIS atau USERNAME" autocomplete="off" value="{{ old('login') }}" required>
                </div>
                <small class="text-muted" id="loginHelperText" style="font-size: 0.7rem; display: block; margin-top: 5px;">
                    Siswa → Masukkan NIS <br> Admin/Guru → Masukkan USERNAME/NIP
                </small>
            </div>

            <div class="input-group-custom">
                <label>Kata Sandi</label>
                <div class="password-wrapper">
                    <i class="fas fa-lock" style="position: absolute; left: 14px; z-index: 2; color:#94a3b8;"></i>
                    <input type="password" name="password" id="passwordField" placeholder="Masukkan password" required>
                    <span class="toggle-password" id="togglePasswordBtn">
                        <i class="fas fa-eye-slash"></i>
                    </span>
                </div>
            </div>

            <div class="info-login">
                <i class="fas fa-info-circle"></i> <strong>Informasi Login:</strong><br>
                • <strong>Siswa</strong> → Masukkan NIS (Nomor Induk Siswa) dan Password<br>
                • <strong>Admin/Guru</strong> → Masukkan Username/NIP dan Password
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-arrow-right-to-bracket"></i> Masuk ke Dashboard
            </button>
        </form>

        <div class="footer-note">
            <i class="fas fa-shield-alt"></i> Keamanan data siswa | Timer & pengawasan otomatis <br>
            Akun dibuat oleh admin
        </div>
    </div>
</div>

<!-- flash message -->
@if(session('success'))
<div id="flash-success" class="flash-message flash-success">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
<script>
    setTimeout(() => {
        let el = document.getElementById('flash-success');
        if(el) { el.style.opacity = '0'; setTimeout(() => el.remove(), 500); }
    }, 2800);
</script>
@endif

@if(session('error'))
<div id="flash-error" class="flash-message flash-error">
    <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
</div>
<script>
    setTimeout(() => {
        let el = document.getElementById('flash-error');
        if(el) { el.style.opacity = '0'; setTimeout(() => el.remove(), 500); }
    }, 2800);
</script>
@endif

@if($errors->any())
<div id="flash-error" class="flash-message flash-error">
    <i class="fas fa-exclamation-triangle"></i> {{ $errors->first() }}
</div>
<script>
    setTimeout(() => {
        let el = document.getElementById('flash-error');
        if(el) { el.style.opacity = '0'; setTimeout(() => el.remove(), 500); }
    }, 2800);
</script>
@endif

<script>
    const roleStudent = document.querySelector('[data-role="student"]');
    const roleAdmin = document.querySelector('[data-role="admin"]');
    const loginInput = document.getElementById('loginInput');
    const loginLabel = document.getElementById('loginLabel');
    const loginHelper = document.getElementById('loginHelperText');

    function setRole(role) {
        if(role === 'student') {
            loginLabel.innerText = 'NIS (SISWA)';
            loginInput.placeholder = 'Masukkan NIS';
            loginHelper.innerHTML = 'Gunakan <strong>NIS</strong> untuk login sebagai siswa.';
            loginInput.setAttribute('autocomplete', 'off');
        } else {
            loginLabel.innerText = 'USERNAME / NIP (ADMIN/GURU)';
            loginInput.placeholder = 'Masukkan USERNAME atau NIP';
            loginHelper.innerHTML = 'Gunakan <strong>USERNAME</strong> atau <strong>NIP</strong> untuk admin/guru.';
        }
        loginInput.setAttribute('data-role-type', role);
    }

    if(roleStudent && roleAdmin) {
        roleStudent.addEventListener('click', () => {
            roleStudent.classList.add('active');
            roleAdmin.classList.remove('active');
            setRole('student');
        });
        roleAdmin.addEventListener('click', () => {
            roleAdmin.classList.add('active');
            roleStudent.classList.remove('active');
            setRole('admin');
        });
    }

    setRole('student');

    const toggleBtn = document.getElementById('togglePasswordBtn');
    const passwordField = document.getElementById('passwordField');

    if(toggleBtn && passwordField) {
        toggleBtn.addEventListener('click', function() {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
        });
    }

    const form = document.getElementById('formAuthentication');
    if(form) {
        form.addEventListener('submit', function(e) {
            const loginVal = loginInput.value.trim();
            const activeRole = document.querySelector('.role-option.active').getAttribute('data-role');
            if(loginVal === '') {
                e.preventDefault();
                showTemporaryMessage('Harap masukkan NIS / USERNAME terlebih dahulu!', 'error');
                return false;
            }
        });
    }

    function showTemporaryMessage(msg, type) {
        let existing = document.querySelector('.flash-message:not(#flash-success):not(#flash-error)');
        if(existing) existing.remove();
        const div = document.createElement('div');
        div.className = `flash-message ${type === 'error' ? 'flash-error' : 'flash-success'}`;
        div.innerHTML = `<i class="fas ${type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i> ${msg}`;
        document.body.appendChild(div);
        setTimeout(() => {
            div.style.opacity = '0';
            setTimeout(() => div.remove(), 500);
        }, 2500);
    }

    const style = document.createElement('style');
    style.textContent = `
        .password-wrapper {
            position: relative;
            width: 100%;
        }
        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            background: white;
            padding: 0 5px;
            font-size: 1rem;
            color: #5b6e8c;
        }
        .input-icon input, .password-wrapper input {
            font-size: 0.9rem;
        }
        .btn-login i {
            font-size: 1rem;
        }
        .info-login br {
            margin-bottom: 2px;
        }
        .portal-header .badge-ujian i {
            margin-right: 6px;
        }
    `;
    document.head.appendChild(style);
</script>

</body>
</html>