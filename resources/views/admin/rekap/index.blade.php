@extends('layouts.admin')

@section('title', 'Rekapitulasi Absensi - Admin Absensi PKL')

@section('admin_content')
<div class="container-fluid p-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="bi bi-file-spreadsheet-fill text-success me-2"></i> Rekapitulasi Absensi PKL</h4>
            <p class="text-muted small mb-0">Laporan rekap kehadiran, persentase keikutsertaan, dan ekspor data CSV/Excel.</p>
        </div>
        <div>
            <a href="{{ route('admin.rekap.export', request()->all()) }}" class="btn btn-success rounded-3 fw-semibold shadow-sm">
                <i class="bi bi-download me-1"></i> Unduh CSV / Excel
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card card-custom p-3 mb-4 shadow-sm">
        <form method="GET" action="{{ route('admin.rekap.index') }}" class="row g-2">
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control bg-light" value="{{ $startDate }}">
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" class="form-control bg-light" value="{{ $endDate }}">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Pilih Peserta</label>
                <select name="participant_id" class="form-select bg-light">
                    <option value="">Semua Peserta</option>
                    @foreach($allParticipants as $p)
                        <option value="{{ $p->id }}" {{ $participantId == $p->id ? 'selected' : '' }}>{{ $p->name }} ({{ $p->participant_id }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Pilih Sekolah</label>
                <select name="school" class="form-select bg-light">
                    <option value="">Semua Sekolah</option>
                    @foreach($schools as $sch)
                        <option value="{{ $sch }}" {{ $school == $sch ? 'selected' : '' }}>{{ $sch }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 text-end mt-2">
                <button type="submit" class="btn btn-primary px-4 rounded-3 fw-semibold">Tampilkan Rekap</button>
            </div>
        </form>
    </div>

    <!-- Data Table Card -->
    <div class="card card-custom p-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Peserta</th>
                        <th>Sekolah / Instansi</th>
                        <th class="text-center">Total Hari Kerja</th>
                        <th class="text-center">Hadir</th>
                        <th class="text-center">Izin</th>
                        <th class="text-center">Sakit</th>
                        <th class="text-center">Alpha</th>
                        <th class="text-center">Persentase Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $index => $r)
                        @php $user = $r['user']; @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $user->name }}</div>
                                <small class="text-muted">ID: {{ $user->participant_id ?? '-' }}</small>
                            </td>
                            <td>{{ $user->school ?? '-' }}</td>
                            <td class="text-center font-weight-bold">{{ $r['total_days'] }} Hari</td>
                            <td class="text-center"><span class="badge bg-success font-weight-bold px-3 py-2 fs-6">{{ $r['present'] }}</span></td>
                            <td class="text-center"><span class="badge bg-warning text-dark font-weight-bold px-3 py-2 fs-6">{{ $r['permission'] }}</span></td>
                            <td class="text-center"><span class="badge bg-danger font-weight-bold px-3 py-2 fs-6">{{ $r['sick'] }}</span></td>
                            <td class="text-center"><span class="badge bg-secondary font-weight-bold px-3 py-2 fs-6">{{ $r['absent'] }}</span></td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 10px; max-width: 100px;">
                                        <div class="progress-bar {{ $r['percentage'] >= 80 ? 'bg-success' : ($r['percentage'] >= 60 ? 'bg-warning' : 'bg-danger') }}" role="progressbar" style="width: {{ $r['percentage'] }}%;"></div>
                                    </div>
                                    <span class="fw-bold text-dark">{{ $r['percentage'] }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">Belum ada data rekapitulasi yang sesuai dengan periode tanggal terpilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
