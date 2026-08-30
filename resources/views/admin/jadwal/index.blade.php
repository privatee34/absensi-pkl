@extends('layouts.admin')

@section('title', 'Kelola Jadwal PKL - Admin Absensi PKL')

@section('admin_content')
<div class="container-fluid p-0" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="bi bi-calendar-check-fill text-primary me-2"></i> Pengaturan Jadwal Kerja PKL</h4>
            <p class="text-muted small mb-0">Atur jam masuk dan jam pulang pelaksanaan PKL untuk setiap hari dalam seminggu.</p>
        </div>
    </div>

    <div class="card card-custom p-4 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Hari</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status Hari</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi Edit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($schedules as $sch)
                        <tr>
                            <td><strong class="text-dark fs-6">{{ $sch->day }}</strong></td>
                            <td><span class="badge bg-success-subtle text-success-emphasis fs-6">{{ \Carbon\Carbon::parse($sch->start_time)->format('H:i') }} WIB</span></td>
                            <td><span class="badge bg-danger-subtle text-danger-emphasis fs-6">{{ \Carbon\Carbon::parse($sch->end_time)->format('H:i') }} WIB</span></td>
                            <td>
                                @if($sch->active)
                                    <span class="badge bg-success rounded-pill px-3 py-1">Aktif (Kerja)</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-3 py-1">Libur</span>
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $sch->description ?? '-' }}</small></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold" onclick="editSchedule({{ json_encode($sch) }})">
                                    <i class="bi bi-pencil-square me-1"></i> Ubah Jam
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Edit Jadwal -->
<div class="modal fade" id="editScheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="editScheduleForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="modalDayTitle">Ubah Jadwal Hari</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-2 px-4">
                    <div class="mb-3">
                        <label for="start_time" class="form-label small fw-semibold">Jam Masuk <span class="text-danger">*</span></label>
                        <input type="time" name="start_time" id="start_time" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label for="end_time" class="form-label small fw-semibold">Jam Pulang <span class="text-danger">*</span></label>
                        <input type="time" name="end_time" id="end_time" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label small fw-semibold">Keterangan Hari</label>
                        <input type="text" name="description" id="description" class="form-control rounded-3" placeholder="Contoh: Hari Kerja Normal">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="active" value="1" id="active">
                        <label class="form-check-label fw-semibold" for="active">
                            Aktifkan sebagai Hari Kerja (Peserta Absen)
                        </label>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function editSchedule(schedule) {
        document.getElementById('modalDayTitle').innerText = `Ubah Jadwal Hari ${schedule.day}`;
        document.getElementById('start_time').value = schedule.start_time;
        document.getElementById('end_time').value = schedule.end_time;
        document.getElementById('description').value = schedule.description || '';
        document.getElementById('active').checked = schedule.active == 1;

        const form = document.getElementById('editScheduleForm');
        form.action = `{{ url('admin/jadwal') }}/${schedule.id}`;

        const modal = new bootstrap.Modal(document.getElementById('editScheduleModal'));
        modal.show();
    }
</script>
@endpush
