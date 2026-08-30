@extends('layouts.app')

@section('title', 'Masuk - Sistem Absensi Peserta PKL')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center px-3 py-4" style="background: linear-gradient(145deg, #0f172a 0%, #1e3a8a 50%, #2563eb 100%);">
    <div class="card card-custom w-100 shadow-lg p-4" style="max-width: 420px; border-radius: 24px;">
        <div class="text-center mb-4">
            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-3" style="width: 64px; height: 64px;">
                <i class="bi bi-geo-alt-fill fs-2"></i>
            </div>
            <h6 class="text-primary fw-bold tracking-widest text-uppercase mb-1" style="letter-spacing: 1.5px;">PKL ATTENDANCE</h6>
            <h3 class="fw-extrabold text-dark mb-1">Absensi PKL</h3>
            <p class="text-muted small">Sistem Absensi Peserta Praktik Kerja Lapangan</p>
        </div>

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold text-secondary">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="bi bi-envelope-fill text-muted"></i></span>
                    <input type="email" class="form-control bg-light border-start-0 rounded-end-3 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="contoh@domain.com" required autofocus>
                </div>
                @error('email')
                    <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold text-secondary">Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="bi bi-lock-fill text-muted"></i></span>
                    <input type="password" class="form-control bg-light border-start-0 rounded-end-3 @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan kata sandi" required>
                </div>
                @error('password')
                    <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label small text-muted" for="remember">
                        Ingat Saya
                    </label>
                </div>
                <a href="#" class="small text-primary text-decoration-none fw-semibold" onclick="alert('Silakan hubungi pembimbing atau administrator sekolah untuk penyetelan ulang kata sandi.'); return false;">Lupa kata sandi?</a>
            </div>

            <button type="submit" class="btn btn-custom-primary w-100 py-3 shadow-sm text-uppercase tracking-wider fw-bold" style="border-radius: 16px;">
                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
            </button>
        </form>

        <div class="mt-4 pt-3 border-top text-center">
            <p class="small text-muted mb-2">Belum memiliki akun peserta? <a href="{{ url('/daftar') }}" class="text-primary fw-bold text-decoration-none">Buat Akun Peserta</a></p>
            <hr class="my-2 border-secondary-subtle">
            <small class="text-muted" style="font-size: 0.78rem;">
                <strong>Akun Demo Pengujian:</strong><br>
                <strong>Admin:</strong> <code>admin@pkl.test</code> | <strong>Peserta:</strong> <code>peserta1@pkl.test</code><br>
                <strong>Kata Sandi:</strong> <code>password</code>
            </small>
        </div>
    </div>
</div>
@endsection
