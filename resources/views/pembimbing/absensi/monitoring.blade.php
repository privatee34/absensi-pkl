@extends('layouts.pembimbing')

@section('title', 'Monitoring Absensi - Pembimbing PKL')

@section('pembimbing_content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="bi bi-geo-alt-fill text-info me-2"></i> Monitoring Absensi Peserta</h4>
            <p class="text-muted small mb-0">Pantau kehadiran dan lokasi absensi peserta bimbingan PKL.</p>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card card-custom p-3 mb-4 shadow-sm">
        <form method="GET" action="{{ route('pembimbing.absensi.monitoring') }}" class="row g-2">
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Tanggal Absensi</label>
                <input type="date" name="date" class="form-control bg-light" value="{{ $date }}" onchange="this.form.submit()">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Cari Peserta</label>
                <input type="text" name="search" class="form-control bg-light" placeholder="Nama / ID Peserta..." value="{{ $search }}">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Sekolah / Instansi</label>
                <select name="school" class="form-select bg-light" onchange="this.form.submit()">
                    <option value="">Semua Sekolah</option>
                    @foreach($schools as $sch)
                        <option value="{{ $sch }}" {{ $schoolFilter == $sch ? 'selected' : '' }}>{{ $sch }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Status Kehadiran</label>
                <select name="status" class="form-select bg-light" onchange="this.form.submit()">
                    <option value="all" {{ $statusFilter == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="present" {{ $statusFilter == 'present' ? 'selected' : '' }}>Hadir</option>
                    <option value="permission" {{ $statusFilter == 'permission' ? 'selected' : '' }}>Izin</option>
                    <option value="sick" {{ $statusFilter == 'sick' ? 'selected' : '' }}>Sakit</option>
                    <option value="absent" {{ $statusFilter == 'absent' ? 'selected' : '' }}>Alpha / Belum Absen</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Monitoring Table -->
    <div class="card card-custom p-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Peserta</th>
                        <th>Sekolah</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th>Jarak Radius</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($monitoringData as $item)
                        @php
                            $user = $item['user'];
                            $att = $item['attendance'];
                            $status = $item['status'];
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $user->name }}</div>
                                <small class="text-muted">ID: {{ $user->participant_id ?? '-' }}</small>
                            </td>
                            <td>{{ $user->school ?? '-' }}</td>
                            <td>{{ $item['check_in'] ? $item['check_in'] . ' WIB' : '-' }}</td>
                            <td>{{ $item['check_out'] ? $item['check_out'] . ' WIB' : '-' }}</td>
                            <td>
                                @if($status === 'present')
                                    <span class="badge bg-success">Hadir</span>
                                @elseif($status === 'permission')
                                    <span class="badge bg-warning text-dark">Izin</span>
                                @elseif($status === 'sick')
                                    <span class="badge bg-danger">Sakit</span>
                                @else
                                    <span class="badge bg-secondary">Alpha</span>
                                @endif
                            </td>
                            <td>
                                @if($item['check_in_distance'] !== null)
                                    <span class="badge bg-light text-dark border">± {{ $item['check_in_distance'] }} meter</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data absensi yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
