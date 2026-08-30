@extends('layouts.peserta')

@section('title', 'Riwayat Absensi - Absensi PKL')

@section('peserta_content')
<div class="container px-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-primary me-2"></i> Riwayat Absensi</h5>
    </div>

    <!-- Filter Card -->
    <div class="card card-custom p-3 mb-4 shadow-sm">
        <form method="GET" action="{{ route('peserta.riwayat') }}" class="row g-2">
            <div class="col-6">
                <label class="form-label small fw-semibold text-muted mb-1">Status</label>
                <select name="status" class="form-select form-select-sm rounded-3" onchange="this.form.submit()">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Hadir</option>
                    <option value="permission" {{ request('status') == 'permission' ? 'selected' : '' }}>Izin</option>
                    <option value="sick" {{ request('status') == 'sick' ? 'selected' : '' }}>Sakit</option>
                    <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Alpha</option>
                </select>
            </div>
            <div class="col-6">
                <label class="form-label small fw-semibold text-muted mb-1">Bulan & Tahun</label>
                <input type="month" name="month" class="form-control form-control-sm rounded-3" value="{{ request('month') }}" onchange="this.form.submit()">
            </div>
        </form>
    </div>

    <!-- History Card List -->
    @if($attendances->count() > 0)
        <div class="d-flex flex-column gap-3 mb-4">
            @foreach($attendances as $att)
                <div class="card card-custom p-3 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <span class="fw-bold text-dark">
                            <i class="bi bi-calendar-event me-1 text-primary"></i> {{ \Carbon\Carbon::parse($att->attendance_date)->translatedFormat('d F Y') }}
                        </span>
                        <div>
                            @if($att->status === 'present')
                                <span class="badge bg-success-subtle text-success-emphasis badge-status"><i class="bi bi-check-circle-fill me-1"></i> Hadir</span>
                            @elseif($att->status === 'permission')
                                <span class="badge bg-warning-subtle text-warning-emphasis badge-status"><i class="bi bi-info-circle-fill me-1"></i> Izin</span>
                            @elseif($att->status === 'sick')
                                <span class="badge bg-danger-subtle text-danger-emphasis badge-status"><i class="bi bi-heart-pulse-fill me-1"></i> Sakit</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary-emphasis badge-status"><i class="bi bi-x-circle-fill me-1"></i> Alpha</span>
                            @endif
                        </div>
                    </div>

                    @if(in_array($att->status, ['present', 'absent']))
                        <div class="row text-center g-2 mt-1">
                            <div class="col-6">
                                <div class="p-2 bg-light rounded-3">
                                    <small class="text-muted d-block">Masuk</small>
                                    <span class="fw-bold text-success">{{ $att->check_in ? \Carbon\Carbon::parse($att->check_in)->format('H:i') . ' WIB' : '-' }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-light rounded-3">
                                    <small class="text-muted d-block">Pulang</small>
                                    <span class="fw-bold text-danger">{{ $att->check_out ? \Carbon\Carbon::parse($att->check_out)->format('H:i') . ' WIB' : '-' }}</span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="p-2 bg-light rounded-3 mt-1">
                            <small class="text-muted d-block">Catatan / Keterangan:</small>
                            <span class="small text-dark">{{ $att->notes ?? 'Pengajuan telah disetujui.' }}</span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $attendances->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="card card-custom p-5 text-center my-4">
            <div class="text-muted mb-3">
                <i class="bi bi-calendar-x display-3"></i>
            </div>
            <h5 class="fw-bold text-dark">Belum Ada Riwayat</h5>
            <p class="text-muted small mb-0">Riwayat absensi kamu akan muncul di sini setelah melakukan absensi.</p>
        </div>
    @endif
</div>
@endsection
