<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /* =========================
        FORM LOGIN
    ========================== */
    public function login()
    {
        $title = 'Login';
        return view('auth.login', compact('title'));
    }

    /* =========================
        PROSES LOGIN
        (Email / Nama / NIS)
    ========================== */
    public function loginAction(Request $request)
    {
        $request->validate([
            'login' => 'required', // email atau nama atau NIS
            'password' => 'required',
        ]);

        $login = $request->login;
        
        // 🔄 PERBAIKAN: Cek apakah input berupa email, nama, atau NIS
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            // Login menggunakan email
            $credentials = [
                'email' => $login,
                'password' => $request->password,
            ];
        } else {
            // Cek apakah input berupa NIS (numeric) atau Nama (string)
            // Cari user berdasarkan NIS atau Nama
            $user = User::where('nip', $login)->orWhere('name', $login)->first();
            
            if (!$user) {
                return back()->with('error', 'Email / Nama / NIS tidak ditemukan');
            }
            
            $credentials = [
                'email' => $user->email,
                'password' => $request->password,
            ];
        }

        // Attempt login
        if (!Auth::attempt($credentials)) {
            return back()->with('error', 'Email / Nama / NIS atau password salah');
        }

        $user = Auth::user();

        // Redirect berdasarkan role
        if ($user->role === 'admin') {
            return redirect()->route('dashboard.admin');
        }

        if ($user->role === 'siswa') {
            return redirect()->route('dashboard.siswa');
        }

        // Role tidak valid
        Auth::logout();
        return redirect()->route('login')
            ->with('error', 'Role tidak dikenali, hubungi admin');
    }

    /* =========================
        FORM REGISTER
        (KHUSUS SISWA)
    ========================== */
    public function register()
    {
        $title = 'Register';
        return view('auth.register', compact('title'));
    }

    /* =========================
        PROSES REGISTER
        (SISWA – TANPA EMAIL INPUT)
    ========================== */
    public function registerAction(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'required|unique:users,nip|unique:pegawai,nip',
            'jabatan' => 'required|string', // jabatan = kelas
            'password' => 'required|min:4|confirmed',
        ]);

        // Simpan ke tabel pegawai (profil siswa)
        $pegawai = Pegawai::create([
            'nama' => $request->name,
            'nip' => $request->nip,        // NIS
            'jabatan' => $request->jabatan, // Kelas
            'foto' => null,
            'tanggal_lahir' => null,
            'is_pejabat' => 0,
            'jenis_pejabat' => null,
        ]);

        // Simpan ke tabel users
        $user = User::create([
            'name' => $request->name,
            // Email dummy otomatis
            'email' => $request->nip . '@student.local',
            'nip' => $request->nip, // NIS
            'pegawai_id' => $pegawai->id,
            'role' => 'siswa',
            'password' => Hash::make($request->password),
        ]);

        // Login otomatis
        Auth::login($user);

        return redirect()->route('dashboard.siswa');
    }

    /* =========================
        LOGOUT
    ========================== */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}