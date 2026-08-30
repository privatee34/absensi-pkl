@extends('layouts.admin')

@section('title', 'Dashboard Admin - Absensi PKL')

@section('admin_content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Beranda Dashboard Admin</h4>
            <p class="text-muted small mb-0">Ringkasan statistik dan aktivitas absensi peserta PKL hari ini ({{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y') }}).</p>
        </div>
        <a href="{{ route('admin.absensi.monitoring') }}" class="btn btn-primary rounded-3 fw-semibold">
            <i class="bi bi-geo-alt-fill me-1"></i> Buka Monitoring GPS
        </a>
    </div>

    <!-- Stats Cards Row -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-2">
            <div class="card card-custom p-3 border-start border-4 border-primary">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">TOTAL PESERTA</small>
                        <h3 class="fw-extrabold text-dark mb-0 mt-1">{{ $totalParticipants }}</h3>
                    </div>
                    <div class="bg-primary-subtle text-primary p-3 rounded-circle">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-2">
            <div class="card card-custom p-3 border-start border-4 border-success">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">SUDAH ABSEN</small>
                        <h3 class="fw-extrabold text-success mb-0 mt-1">{{ $checkedInCount }}</h3>
                    </div>
                    <div class="bg-success-subtle text-success p-3 rounded-circle">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-2">
            <div class="card card-custom p-3 border-start border-4 border-warning">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">BELUM ABSEN</small>
                        <h3 class="fw-extrabold text-warning-emphasis mb-0 mt-1">{{ $notCheckedInCount }}</h3>
                    </div>
                    <div class="bg-warning-subtle text-warning-emphasis p-3 rounded-circle">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-2">
            <div class="card card-custom p-3 border-start border-4 border-info">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">IZIN</small>
                        <h3 class="fw-extrabold text-info mb-0 mt-1">{{ $permissionCount }}</h3>
                    </div>
                    <div class="bg-info-subtle text-info p-3 rounded-circle">
                        <i class="bi bi-file-earmark-text fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-2">
            <div class="card card-custom p-3 border-start border-4 border-danger">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">SAKIT</small>
                        <h3 class="fw-extrabold text-danger mb-0 mt-1">{{ $sickCount }}</h3>
                    </div>
                    <div class="bg-danger-subtle text-danger p-3 rounded-circle">
                        <i class="bi bi-heart-pulse-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-2">
            <div class="card card-custom p-3 border-start border-4 border-secondary">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">ALPHA</small>
                        <h3 class="fw-extrabold text-secondary mb-0 mt-1">{{ $absentCount }}</h3>
                    </div>
                    <div class="bg-secondary-subtle text-secondary p-3 rounded-circle">
                        <i class="bi bi-x-circle-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Pending Requests if any -->
    @if($pendingLeaveRequests > 0)
        <div class="alert alert-warning d-flex align-items-center justify-content-between rounded-4 shadow-sm mb-4">
            <div>
                <i class="bi bi-bell-fill me-2 fs-5 text-warning-emphasis"></i>
                <strong class="text-dark">Ada {{ $pendingLeaveRequests }} pengajuan izin/sakit baru</strong> yang memerlukan verifikasi dan persetujuan kamu.
            </div>
            <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-warning btn-sm rounded-pill font-weight-bold px-3 py-1">Tinjau Pengajuan</a>
        </div>
    @endif

    <!-- Recent Attendance Table Card -->
    <div class="card card-custom p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-dark mb-0">Aktivitas Absensi Terbaru Hari Ini</h5>
            <a href="{{ route('admin.absensi.monitoring') }}" class="btn btn-outline-primary btn-sm rounded-pill">Lihat Seluruhnya</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Peserta</th>
                        <th>Sekolah</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentAttendances as $att)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px;">
                                        {{ substr($att->user->name ?? 'P', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $att->user->name ?? 'Peserta' }}</div>
                                        <small class="text-muted">ID: {{ $att->user->participant_id ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $att->user->school ?? '-' }}</td>
                            <td>
                                @if($att->check_in)
                                    <span class="badge bg-success-subtle text-success-emphasis px-2 py-1"><i class="bi bi-clock me-1"></i> {{ \Carbon\Carbon::parse($att->check_in)->format('H:i') }} WIB</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($att->check_out)
                                    <span class="badge bg-danger-subtle text-danger-emphasis px-2 py-1"><i class="bi bi-clock me-1"></i> {{ \Carbon\Carbon::parse($att->check_out)->format('H:i') }} WIB</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($att->status === 'present')
                                    <span class="badge bg-success">Hadir</span>
                                @elseif($att->status === 'permission')
                                    <span class="badge bg-warning text-dark">Izin</span>
                                @elseif($att->status === 'sick')
                                    <span class="badge bg-danger">Sakit</span>
                                @else
                                    <span class="badge bg-secondary">Alpha</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada aktivitas absensi tercatat hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
