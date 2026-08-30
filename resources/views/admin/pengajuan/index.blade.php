@extends('layouts.admin')

@section('title', 'Kelola Pengajuan Izin / Sakit - Admin Absensi PKL')

@section('admin_content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="bi bi-file-earmark-text-fill text-warning me-2"></i> Pengajuan Izin & Sakit Peserta</h4>
            <p class="text-muted small mb-0">Tinjau dan proses verifikasi pengajuan izin serta sakit dari peserta PKL.</p>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card card-custom p-3 mb-4 shadow-sm">
        <form method="GET" action="{{ route('admin.pengajuan.index') }}" class="row g-2">
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Status Pengajuan</label>
                <select name="status" class="form-select bg-light" onchange="this.form.submit()">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Jenis Pengajuan</label>
                <select name="type" class="form-select bg-light" onchange="this.form.submit()">
                    <option value="all" {{ request('type') == 'all' ? 'selected' : '' }}>Semua Jenis</option>
                    <option value="permission" {{ request('type') == 'permission' ? 'selected' : '' }}>Izin</option>
                    <option value="sick" {{ request('type') == 'sick' ? 'selected' : '' }}>Sakit</option>
                </select>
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
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Alasan</th>
                        <th>Lampiran</th>
                        <th>Status</th>
                        <th class="text-center">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaveRequests as $index => $req)
                        <tr>
                            <td>{{ $leaveRequests->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $req->user->name ?? 'Peserta' }}</div>
                                <small class="text-muted">{{ $req->user->school ?? '-' }}</small>
                            </td>
                            <td>
                                @if($req->type === 'sick')
                                    <span class="badge bg-danger-subtle text-danger-emphasis px-2 py-1"><i class="bi bi-heart-pulse-fill me-1"></i> Sakit</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis px-2 py-1"><i class="bi bi-file-earmark-text me-1"></i> Izin</span>
                                @endif
                            </td>
                            <td><span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($req->date)->translatedFormat('d F Y') }}</span></td>
                            <td style="max-width: 250px;">
                                <div class="text-truncate" title="{{ $req->reason }}">{{ $req->reason }}</div>
                            </td>
                            <td>
                                @if($req->attachment)
                                    <a href="{{ asset('storage/' . $req->attachment) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill py-0 px-2">
                                        <i class="bi bi-paperclip"></i> Lihat
                                    </a>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                @if($req->status === 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($req->status === 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($req->status === 'pending')
                                    <div class="d-flex justify-content-center gap-1">
                                        <form action="{{ route('admin.pengajuan.approve', $req->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui pengajuan izin/sakit ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm rounded-3 fw-semibold">
                                                <i class="bi bi-check-lg me-1"></i> Setujui
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-outline-danger btn-sm rounded-3 fw-semibold" onclick="openRejectModal({{ $req->id }})">
                                            <i class="bi bi-x-lg me-1"></i> Tolak
                                        </button>
                                    </div>
                                @else
                                    <small class="text-muted">
                                        Oleh: {{ $req->reviewer->name ?? 'Admin' }}
                                    </small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data pengajuan yang perlu diproses.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 d-flex justify-content-end">
            {{ $leaveRequests->links() }}
        </div>
    </div>
</div>

<!-- Modal Tolak Pengajuan -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="rejectForm" method="POST" action="">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-danger"><i class="bi bi-x-circle-fill me-2"></i> Tolak Pengajuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-2 px-4">
                    <p class="small text-muted mb-3">Berikan catatan atau alasan mengapa pengajuan izin/sakit ini ditolak.</p>
                    <div class="mb-3">
                        <label for="admin_note" class="form-label small fw-semibold">Catatan / Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="admin_note" id="admin_note" rows="3" class="form-control rounded-3" placeholder="Contoh: Berkas surat sakit tidak sesuai..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">Konfirmasi Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openRejectModal(requestId) {
        const form = document.getElementById('rejectForm');
        form.action = `{{ url('admin/pengajuan') }}/${requestId}/tolak`;
        const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
        modal.show();
    }
</script>
@endpush
