@extends('layouts.peserta')

@section('title', 'Profil Saya - Absensi PKL')

@section('peserta_content')
<div class="container px-3">
    <div class="card card-custom p-4 mb-4 text-center shadow-sm">
        <div class="position-relative d-inline-block mx-auto mb-3">
            @if($user->photo)
                <img src="{{ asset('storage/' . $user->photo) }}" class="rounded-circle border border-3 border-primary shadow" style="width: 100px; height: 100px; object-fit: cover;">
            @else
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow mx-auto" style="width: 100px; height: 100px;">
                    <i class="bi bi-person-fill display-4"></i>
                </div>
            @endif
        </div>

        <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
        <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-3 py-1 fw-semibold mb-3">
            ID: {{ $user->participant_id ?? 'PKL-PESERTA' }}
        </span>

        <!-- Upload Photo Form -->
        <form action="{{ route('peserta.profil.foto') }}" method="POST" enctype="multipart/form-data" class="mt-2">
            @csrf
            <div class="input-group input-group-sm max-w-xs mx-auto" style="max-width: 280px;">
                <input type="file" name="photo" class="form-control rounded-start-3" accept="image/*" required>
                <button type="submit" class="btn btn-outline-primary fw-semibold rounded-end-3">Unggah</button>
            </div>
            <small class="text-muted d-block mt-1">Ubah foto profil (JPG/PNG, Max 2MB)</small>
        </form>
    </div>

    <!-- Detail Information Card -->
    <div class="card card-custom p-4 mb-4 shadow-sm">
        <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">Informasi Peserta PKL</h6>

        <div class="row g-3">
            <div class="col-12">
                <small class="text-muted d-block">Alamat Email</small>
                <span class="fw-bold text-dark"><i class="bi bi-envelope me-1 text-muted"></i> {{ $user->email }}</span>
            </div>
            <div class="col-6">
                <small class="text-muted d-block">Sekolah / Instansi</small>
                <span class="fw-bold text-dark"><i class="bi bi-building me-1 text-muted"></i> {{ $user->school ?? '-' }}</span>
            </div>
            <div class="col-6">
                <small class="text-muted d-block">Jurusan</small>
                <span class="fw-bold text-dark">{{ $user->major ?? '-' }}</span>
            </div>
            <div class="col-6">
                <small class="text-muted d-block">Kelas</small>
                <span class="fw-bold text-dark">{{ $user->class_name ?? '-' }}</span>
            </div>
            <div class="col-6">
                <small class="text-muted d-block">Nomor Telepon / HP</small>
                <span class="fw-bold text-dark"><i class="bi bi-telephone me-1 text-muted"></i> {{ $user->phone ?? '-' }}</span>
            </div>
            <div class="col-6">
                <small class="text-muted d-block">Tanggal Mulai PKL</small>
                <span class="fw-bold text-dark">{{ $user->start_date ? \Carbon\Carbon::parse($user->start_date)->translatedFormat('d F Y') : '-' }}</span>
            </div>
            <div class="col-6">
                <small class="text-muted d-block">Tanggal Selesai PKL</small>
                <span class="fw-bold text-dark">{{ $user->end_date ? \Carbon\Carbon::parse($user->end_date)->translatedFormat('d F Y') : '-' }}</span>
            </div>
            <div class="col-12">
                <small class="text-muted d-block">Status Akun</small>
                <span class="badge bg-success rounded-pill px-3 py-1 fw-semibold">Aktif</span>
            </div>
        </div>
    </div>
</div>
@endsection
