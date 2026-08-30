@extends('layouts.app')

@section('title', 'Buat Akun Peserta - Absensi PKL')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center px-3 py-4" style="background: linear-gradient(145deg, #0f172a 0%, #1e3a8a 50%, #2563eb 100%);">
    <div class="card card-custom w-100 shadow-lg p-4 my-3" style="max-width: 540px; border-radius: 24px;">
        <div class="text-center mb-4">
            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mb-3" style="width: 60px; height: 60px;">
                <i class="bi bi-person-plus-fill fs-2"></i>
            </div>
            <h6 class="text-primary fw-bold tracking-widest text-uppercase mb-1" style="letter-spacing: 1.5px;">PKL ATTENDANCE</h6>
            <h3 class="fw-extrabold text-dark mb-1">Buat Akun Peserta</h3>
            <p class="text-muted small">Lengkapi data diri kamu untuk mendaftar sistem absensi PKL</p>
        </div>

        <form method="POST" action="{{ url('/register') }}">
            @csrf

            <div class="row g-3">
                <div class="col-12">
                    <label for="name" class="form-label small fw-semibold text-secondary">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-light rounded-3 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap kamu" required autofocus>
                    @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="participant_id" class="form-label small fw-semibold text-secondary">ID Peserta / NIS / NIM <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-light rounded-3 @error('participant_id') is-invalid @enderror" id="participant_id" name="participant_id" value="{{ old('participant_id') }}" placeholder="Contoh: PKL-2026-001" required>
                    @error('participant_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label small fw-semibold text-secondary">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control bg-light rounded-3 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="email@domain.com" required>
                    @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label for="school" class="form-label small fw-semibold text-secondary">Sekolah / Perguruan Tinggi <span class="text-danger">*</span></label>
                    <input type="text" class="form-control bg-light rounded-3 @error('school') is-invalid @enderror" id="school" name="school" value="{{ old('school') }}" placeholder="Contoh: SMK Negeri 1 Jakarta" required>
                    @error('school') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="major" class="form-label small fw-semibold text-secondary">Jurusan / Keahlian</label>
                    <input type="text" class="form-control bg-light rounded-3 @error('major') is-invalid @enderror" id="major" name="major" value="{{ old('major') }}" placeholder="Contoh: Rekayasa Perangkat Lunak">
                    @error('major') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="class_name" class="form-label small fw-semibold text-secondary">Kelas / Tingkat</label>
                    <input type="text" class="form-control bg-light rounded-3 @error('class_name') is-invalid @enderror" id="class_name" name="class_name" value="{{ old('class_name') }}" placeholder="Contoh: XII RPL 1">
                    @error('class_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label for="phone" class="form-label small fw-semibold text-secondary">Nomor HP / WhatsApp</label>
                    <input type="text" class="form-control bg-light rounded-3 @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Contoh: 081234567890">
                    @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label small fw-semibold text-secondary">Kata Sandi <span class="text-danger">*</span></label>
                    <input type="password" class="form-control bg-light rounded-3 @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimal 6 karakter" required>
                    @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label small fw-semibold text-secondary">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                    <input type="password" class="form-control bg-light rounded-3" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required>
                </div>
            </div>

            <button type="submit" class="btn btn-custom-primary w-100 py-3 shadow-sm text-uppercase tracking-wider fw-bold mt-4" style="border-radius: 16px;">
                <i class="bi bi-person-check-fill me-2"></i> Daftar Akun Peserta
            </button>
        </form>

        <div class="mt-4 pt-3 border-top text-center">
            <p class="small text-muted mb-0">Sudah memiliki akun? <a href="{{ url('/login') }}" class="text-primary fw-bold text-decoration-none">Masuk di sini</a></p>
        </div>
    </div>
</div>
@endsection
