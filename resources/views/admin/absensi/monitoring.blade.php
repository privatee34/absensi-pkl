@extends('layouts.admin')

@section('title', 'Monitoring Absensi Peserta - Admin Absensi PKL')

@section('admin_content')
<div class="container-fluid p-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Monitoring Absensi & GPS Peserta</h4>
            <p class="text-muted small mb-0">Pantau status kehadiran dan verifikasi lokasi absensi Geolocation peserta secara realtime.</p>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card card-custom p-3 mb-4 shadow-sm">
        <form method="GET" action="{{ route('admin.absensi.monitoring') }}" class="row g-2">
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

    <!-- Data Monitoring Table -->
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
                        <th class="text-center">Aksi Peta</th>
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
                                <div class="d-flex align-items-center gap-2">
                                    @if($user->photo)
                                        <img src="{{ asset('storage/' . $user->photo) }}" class="rounded-circle border" style="width: 38px; height: 38px; object-fit: cover;">
                                    @else
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark">{{ $user->name }}</div>
                                        <small class="text-muted">ID: {{ $user->participant_id ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->school ?? '-' }}</td>
                            <td>
                                @if($item['check_in'])
                                    <span class="fw-semibold text-success"><i class="bi bi-clock me-1"></i> {{ \Carbon\Carbon::parse($item['check_in'])->format('H:i') }} WIB</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($item['check_out'])
                                    <span class="fw-semibold text-danger"><i class="bi bi-clock me-1"></i> {{ \Carbon\Carbon::parse($item['check_out'])->format('H:i') }} WIB</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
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
                                    <span class="badge bg-light text-dark border"><i class="bi bi-geo me-1"></i> ± {{ $item['check_in_distance'] }} meter</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($att && ($att->check_in_latitude || $att->check_out_latitude))
                                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" onclick="openMapModal({{ $att->id }})">
                                        <i class="bi bi-map-fill me-1"></i> Lihat Peta
                                    </button>
                                @else
                                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" disabled>
                                        <i class="bi bi-geo-alt me-1"></i> Tanpa Lokasi
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data yang sesuai dengan filter pencarian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail Lokasi Peta Leaflet.js -->
<div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="mapModalLabel"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Peta Lokasi Absensi Peserta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-3">
                <div class="p-3 bg-light rounded-4 border mb-3">
                    <div class="row g-2 small">
                        <div class="col-md-6">
                            <strong>Nama Peserta:</strong> <span id="mapModalParticipantName">-</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Tanggal:</strong> <span id="mapModalDate">-</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Lokasi Absen Masuk:</strong> <span id="mapModalCheckInInfo" class="text-success">-</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Lokasi Absen Pulang:</strong> <span id="mapModalCheckOutInfo" class="text-danger">-</span>
                        </div>
                    </div>
                </div>

                <div id="leafletMap" style="height: 380px; width: 100%; border-radius: 16px;"></div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let mapInstance = null;
    let markersGroup = null;

    function openMapModal(attendanceId) {
        const mapModal = new bootstrap.Modal(document.getElementById('mapModal'));
        mapModal.show();

        fetch(`{{ url('admin/absensi/detail') }}/${attendanceId}`)
            .then(res => res.json())
            .then(data => {
                const att = data.attendance;
                const settings = data.settings;

                document.getElementById('mapModalParticipantName').innerText = att.user ? att.user.name : '-';
                document.getElementById('mapModalDate').innerText = att.attendance_date;
                
                document.getElementById('mapModalCheckInInfo').innerText = att.check_in 
                    ? `${att.check_in} WIB (Jarak: ${data.check_in_distance || '-'} m)` 
                    : 'Belum Absen Masuk';

                document.getElementById('mapModalCheckOutInfo').innerText = att.check_out 
                    ? `${att.check_out} WIB (Jarak: ${data.check_out_distance || '-'} m)` 
                    : 'Belum Absen Pulang';

                // Inisialisasi Peta Leaflet jika belum dibuat
                setTimeout(() => {
                    if (!mapInstance) {
                        mapInstance = L.map('leafletMap').setView([-6.2088, 106.8456], 15);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '© OpenStreetMap'
                        }).addTo(mapInstance);
                    } else {
                        mapInstance.invalidateSize();
                    }

                    if (markersGroup) {
                        markersGroup.clearLayers();
                    } else {
                        markersGroup = L.layerGroup().addTo(mapInstance);
                    }

                    let bounds = [];

                    // Lingkaran Radius Kantor
                    if (settings && settings.allowed_latitude && settings.allowed_longitude) {
                        const officeCircle = L.circle([settings.allowed_latitude, settings.allowed_longitude], {
                            color: '#2563eb',
                            fillColor: '#3b82f6',
                            fillOpacity: 0.2,
                            radius: settings.allowed_radius || 200
                        }).addTo(markersGroup);
                        officeCircle.bindPopup(`<b>${settings.organization_name || 'Area PKL'}</b><br>Radius: ${settings.allowed_radius} meter`);
                        bounds.push([settings.allowed_latitude, settings.allowed_longitude]);
                    }

                    // Marker Absen Masuk
                    if (att.check_in_latitude && att.check_in_longitude) {
                        const inMarker = L.marker([att.check_in_latitude, att.check_in_longitude]).addTo(markersGroup);
                        inMarker.bindPopup(`<b>🟢 Absen Masuk</b><br>Jam: ${att.check_in}<br>Akurasi: ±${att.check_in_accuracy} m`);
                        bounds.push([att.check_in_latitude, att.check_in_longitude]);
                    }

                    // Marker Absen Pulang
                    if (att.check_out_latitude && att.check_out_longitude) {
                        const outMarker = L.marker([att.check_out_latitude, att.check_out_longitude]).addTo(markersGroup);
                        outMarker.bindPopup(`<b>🔴 Absen Pulang</b><br>Jam: ${att.check_out}<br>Akurasi: ±${att.check_out_accuracy} m`);
                        bounds.push([att.check_out_latitude, att.check_out_longitude]);
                    }

                    if (bounds.length > 0) {
                        mapInstance.fitBounds(bounds, { padding: [50, 50] });
                    }
                }, 300);
            })
            .catch(err => {
                console.error(err);
                alert('Gagal mengambil data koordinat lokasi.');
            });
    }
</script>
@endpush
