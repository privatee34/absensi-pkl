@extends('layouts.peserta')

@section('title', 'Pengajuan Izin / Sakit - Absensi PKL')

@section('peserta_content')
<div class="container px-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-file-earmark-plus-fill text-warning me-2"></i> Pengajuan Izin / Sakit</h5>
    </div>

    <!-- Form Card -->
    <div class="card card-custom p-4 mb-4 shadow-sm">
        <h6 class="fw-bold text-primary mb-3">Formulir Pengajuan Baru</h6>

        <form action="{{ route('peserta.pengajuan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="type" class="form-label small fw-semibold text-secondary">Jenis Pengajuan</label>
                <select name="type" id="type" class="form-select rounded-3 @error('type') is-invalid @enderror" required>
                    <option value="" disabled selected>-- Pilih Jenis Pengajuan --</option>
                    <option value="permission" {{ old('type') == 'permission' ? 'selected' : '' }}>Izin (Acara Keluarga / Keperluan Penting)</option>
                    <option value="sick" {{ old('type') == 'sick' ? 'selected' : '' }}>Sakit (Menyertakan Surat Dokter)</option>
                </select>
                @error('type')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="date" class="form-label small fw-semibold text-secondary">Tanggal Izin / Sakit</label>
                <input type="date" name="date" id="date" class="form-control rounded-3 @error('date') is-invalid @enderror" value="{{ old('date', \Carbon\Carbon::today()->toDateString()) }}" required>
                @error('date')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="reason" class="form-label small fw-semibold text-secondary">Alasan Pengajuan</label>
                <textarea name="reason" id="reason" rows="3" class="form-control rounded-3 @error('reason') is-invalid @enderror" placeholder="Tuliskan alasan lengkap pengajuan kamu..." required>{{ old('reason') }}</textarea>
                @error('reason')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="attachment" class="form-label small fw-semibold text-secondary">Lampiran Bukti (Opsional)</label>
                <input type="file" name="attachment" id="attachment" class="form-control rounded-3 @error('attachment') is-invalid @enderror" accept="image/*,.pdf">
                <small class="text-muted d-block mt-1">Format: JPG, PNG, atau PDF (Maksimal 5MB)</small>
                @error('attachment')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-custom-primary w-100 py-3 rounded-4 shadow-sm fw-bold">
                <i class="bi bi-send-fill me-2"></i> Kirim Pengajuan
            </button>
        </form>
    </div>

    <!-- History List -->
    <h6 class="fw-bold text-dark mb-3">Daftar Status Pengajuan Saya</h6>

    @if($leaveRequests->count() > 0)
        <div class="d-flex flex-column gap-3 mb-4">
            @foreach($leaveRequests as $req)
                <div class="card card-custom p-3 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <span class="fw-bold text-dark">
                            {{ $req->type === 'sick' ? '🤒 Sakit' : '📄 Izin' }} - {{ \Carbon\Carbon::parse($req->date)->translatedFormat('d F Y') }}
                        </span>
                        <div>
                            @if($req->status === 'pending')
                                <span class="badge bg-warning text-dark badge-status">🟡 Menunggu</span>
                            @elseif($req->status === 'approved')
                                <span class="badge bg-success text-white badge-status">🟢 Disetujui</span>
                            @else
                                <span class="badge bg-danger text-white badge-status">🔴 Ditolak</span>
                            @endif
                        </div>
                    </div>

                    <p class="small text-secondary mb-2"><strong>Alasan:</strong> {{ $req->reason }}</p>

                    @if($req->attachment)
                        <div class="mb-2">
                            <a href="{{ asset('storage/' . $req->attachment) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill">
                                <i class="bi bi-paperclip me-1"></i> Lihat Berkas Lampiran
                            </a>
                        </div>
                    @endif

                    @if($req->status === 'rejected' && $req->admin_note)
                        <div class="alert alert-danger py-2 px-3 mb-0 rounded-3 small">
                            <strong>Catatan Admin/Pembimbing:</strong> {{ $req->admin_note }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center">
            {{ $leaveRequests->links() }}
        </div>
    @else
        <div class="card card-custom p-4 text-center">
            <small class="text-muted">Belum ada pengajuan izin atau sakit yang dibuat.</small>
        </div>
    @endif
</div>
@endsection
