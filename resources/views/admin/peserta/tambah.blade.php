@extends('layouts.admin')

@section('title', 'Tambah Peserta PKL - Admin Absensi PKL')

@section('admin_content')
<div class="container-fluid p-0" style="max-width: 800px;">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.peserta.index') }}" class="btn btn-outline-secondary me-3 rounded-circle" style="width: 40px; height: 40px; padding: 6px 0;">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        <div>
            <h4 class="fw-bold text-dark mb-0">Tambah Peserta PKL Baru</h4>
            <small class="text-muted">Isi formulir berikut untuk mendaftarkan akun peserta PKL baru.</small>
        </div>
    </div>

    <div class="card card-custom p-4 shadow-sm">
        <form action="{{ route('admin.peserta.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label small fw-semibold text-secondary">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Masukkan nama peserta" required>
                    @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="participant_id" class="form-label small fw-semibold text-secondary">ID Peserta / NIS / NIM <span class="text-danger">*</span></label>
                    <input type="text" name="participant_id" id="participant_id" class="form-control @error('participant_id') is-invalid @enderror" value="{{ old('participant_id') }}" placeholder="Contoh: PKL-2026-005" required>
                    @error('participant_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label small fw-semibold text-secondary">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="email@domain.com" required>
                    @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label small fw-semibold text-secondary">Kata Sandi Awal <span class="text-danger">*</span></label>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
                    @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="school" class="form-label small fw-semibold text-secondary">Sekolah / Perguruan Tinggi <span class="text-danger">*</span></label>
                    <input type="text" name="school" id="school" class="form-control @error('school') is-invalid @enderror" value="{{ old('school') }}" placeholder="Contoh: SMK Negeri 1 Jakarta" required>
                    @error('school') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="major" class="form-label small fw-semibold text-secondary">Jurusan / Program Studi</label>
                    <input type="text" name="major" id="major" class="form-control @error('major') is-invalid @enderror" value="{{ old('major') }}" placeholder="Contoh: Rekayasa Perangkat Lunak">
                    @error('major') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="class_name" class="form-label small fw-semibold text-secondary">Kelas / Tingkat</label>
                    <input type="text" name="class_name" id="class_name" class="form-control @error('class_name') is-invalid @enderror" value="{{ old('class_name') }}" placeholder="Contoh: XII RPL 1">
                    @error('class_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="phone" class="form-label small fw-semibold text-secondary">Nomor HP / WhatsApp</label>
                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="Contoh: 081234567890">
                    @error('phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="start_date" class="form-label small fw-semibold text-secondary">Tanggal Mulai PKL</label>
                    <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}">
                    @error('start_date') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="end_date" class="form-label small fw-semibold text-secondary">Tanggal Selesai PKL</label>
                    <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}">
                    @error('end_date') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label for="photo" class="form-label small fw-semibold text-secondary">Foto Profil (Opsional)</label>
                    <input type="file" name="photo" id="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                    <small class="text-muted">Format: JPG, PNG (Max 2MB)</small>
                    @error('photo') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                <a href="{{ route('admin.peserta.index') }}" class="btn btn-outline-secondary px-4 rounded-3">Batal</a>
                <button type="submit" class="btn btn-primary px-4 rounded-3 fw-bold">Simpan Peserta</button>
            </div>
        </form>
    </div>
</div>
@endsection
