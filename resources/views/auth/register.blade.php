@extends('layouts.auth')

@section('content')

<!-- ================= TITLE ================= -->
<div class="text-center mb-4">
    <h4 class="fw-bold mb-1">Registrasi Akun Siswa</h4>
    <p class="text-muted mb-0">
        Silakan isi data untuk mengikuti ulangan harian
    </p>
</div>

<!-- ================= FORM REGISTER ================= -->
<form id="formAuthentication" class="mb-3" action="{{ route('registerAction') }}" method="POST">
    @csrf

    <!-- NAMA -->
    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input
            type="text"
            class="form-control @error('name') is-invalid @enderror"
            name="name"
            value="{{ old('name') }}"
            placeholder="Nama lengkap siswa"
            autocomplete="off"
            required
        />
        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- NIS (BACKEND: nip) -->
    <div class="mb-3">
        <label class="form-label">NIS</label>
        <input
            type="number"
            class="form-control @error('nip') is-invalid @enderror"
            name="nip"
            value="{{ old('nip') }}"
            placeholder="Nomor Induk Siswa"
            autocomplete="off"
            required
        />
        @error('nip')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

   


    <!-- KELAS (BACKEND: jabatan) -->
    <div class="mb-3">
        <label class="form-label">Kelas</label>
        <input
            type="text"
            class="form-control @error('jabatan') is-invalid @enderror"
            name="jabatan"
            value="{{ old('jabatan') }}"
            placeholder="Contoh: X RPL 1"
            autocomplete="off"
            required
        />
        @error('jabatan')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- PASSWORD -->
    <div class="mb-3 form-password-toggle">
        <label class="form-label">Password</label>
        <div class="input-group input-group-merge">
            <input
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                name="password"
                placeholder="••••••••"
                autocomplete="off"
                required
            />
            <span class="input-group-text cursor-pointer">
                <i class="bx bx-hide"></i>
            </span>
        </div>
        @error('password')
            <div class="invalid-feedback d-block">
                {{ $message }}
            </div>
        @enderror
    </div>

    <!-- BUTTON -->
    <div class="mb-3">
        <button class="btn btn-primary d-grid w-100" type="submit">
            Daftar Akun
        </button>
    </div>
</form>

<!-- ================= LINK LOGIN ================= -->
<p class="text-center mb-0">
    <span>Sudah punya akun?</span>
    <a href="{{ route('login') }}" class="fw-semibold">
        Login di sini
    </a>
</p>

@endsection
