@extends('layouts.admin')

@section('title', 'Pengaturan Sistem & Lokasi - Admin Absensi PKL')

@section('admin_content')
<div class="container-fluid p-0" style="max-width: 1000px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="bi bi-gear-fill text-primary me-2"></i> Pengaturan Sistem & Radius Lokasi PKL</h4>
            <p class="text-muted small mb-0">Kelola titik lokasi instansi/kantor PKL, batasan radius Geolocation, serta aturan absensi.</p>
        </div>
    </div>

    <div class="card card-custom p-4 shadow-sm">
        <form action="{{ route('admin.pengaturan.update') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="organization_name" class="form-label small fw-semibold text-secondary">Nama Instansi / Perusahaan PKL <span class="text-danger">*</span></label>
                    <input type="text" name="organization_name" id="organization_name" class="form-control @error('organization_name') is-invalid @enderror" value="{{ old('organization_name', $settings->organization_name) }}" required>
                    @error('organization_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="timezone" class="form-label small fw-semibold text-secondary">Zona Waktu Sistem <span class="text-danger">*</span></label>
                    <select name="timezone" id="timezone" class="form-select @error('timezone') is-invalid @enderror" required>
                        <option value="Asia/Jakarta" {{ old('timezone', $settings->timezone) == 'Asia/Jakarta' ? 'selected' : '' }}>Asia/Jakarta (WIB)</option>
                        <option value="Asia/Makassar" {{ old('timezone', $settings->timezone) == 'Asia/Makassar' ? 'selected' : '' }}>Asia/Makassar (WITA)</option>
                        <option value="Asia/Jayapura" {{ old('timezone', $settings->timezone) == 'Asia/Jayapura' ? 'selected' : '' }}>Asia/Jayapura (WIT)</option>
                    </select>
                    @error('timezone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="attendance_start" class="form-label small fw-semibold text-secondary">Mulai Jam Absen Masuk <span class="text-danger">*</span></label>
                    <input type="time" name="attendance_start" id="attendance_start" class="form-control @error('attendance_start') is-invalid @enderror" value="{{ old('attendance_start', substr($settings->attendance_start, 0, 5)) }}" required>
                    @error('attendance_start') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="attendance_end" class="form-label small fw-semibold text-secondary">Akhir Jam Absen Masuk <span class="text-danger">*</span></label>
                    <input type="time" name="attendance_end" id="attendance_end" class="form-control @error('attendance_end') is-invalid @enderror" value="{{ old('attendance_end', substr($settings->attendance_end, 0, 5)) }}" required>
                    @error('attendance_end') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="checkout_start" class="form-label small fw-semibold text-secondary">Mulai Jam Absen Pulang <span class="text-danger">*</span></label>
                    <input type="time" name="checkout_start" id="checkout_start" class="form-control @error('checkout_start') is-invalid @enderror" value="{{ old('checkout_start', substr($settings->checkout_start, 0, 5)) }}" required>
                    @error('checkout_start') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <hr class="my-4">

                <h6 class="fw-bold text-primary mb-2"><i class="bi bi-geo-alt me-1"></i> Konfigurasi Koordinat & Radius GPS</h6>

                <div class="col-md-4">
                    <label for="allowed_latitude" class="form-label small fw-semibold text-secondary">Latitude Lokasi PKL <span class="text-danger">*</span></label>
                    <input type="number" step="any" name="allowed_latitude" id="allowed_latitude" class="form-control @error('allowed_latitude') is-invalid @enderror" value="{{ old('allowed_latitude', $settings->allowed_latitude) }}" required>
                    @error('allowed_latitude') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="allowed_longitude" class="form-label small fw-semibold text-secondary">Longitude Lokasi PKL <span class="text-danger">*</span></label>
                    <input type="number" step="any" name="allowed_longitude" id="allowed_longitude" class="form-control @error('allowed_longitude') is-invalid @enderror" value="{{ old('allowed_longitude', $settings->allowed_longitude) }}" required>
                    @error('allowed_longitude') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="allowed_radius" class="form-label small fw-semibold text-secondary">Maksimal Radius (Meter) <span class="text-danger">*</span></label>
                    <input type="number" name="allowed_radius" id="allowed_radius" class="form-control @error('allowed_radius') is-invalid @enderror" value="{{ old('allowed_radius', $settings->allowed_radius) }}" placeholder="Contoh: 200" required>
                    @error('allowed_radius') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="gps_required" value="1" id="gps_required" {{ old('gps_required', $settings->gps_required) ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold text-dark" for="gps_required">
                            Wajibkan Validasi GPS Radius pada Absensi Peserta
                        </label>
                    </div>
                </div>

                <!-- Interactive Leaflet Map Picker -->
                <div class="col-12 mt-3">
                    <label class="form-label small fw-semibold text-secondary">Pratinjau Peta Radius Kantor (Klik pada peta untuk mengubah titik lokasi)</label>
                    <div id="settingsMap" style="height: 300px; width: 100%; border-radius: 16px;" class="border"></div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 fw-bold">
                    <i class="bi bi-save me-1"></i> Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const initialLat = parseFloat(document.getElementById('allowed_latitude').value) || -6.2088;
        const initialLng = parseFloat(document.getElementById('allowed_longitude').value) || 106.8456;
        let radiusVal = parseInt(document.getElementById('allowed_radius').value) || 200;

        const map = L.map('settingsMap').setView([initialLat, initialLng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        let marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);
        let circle = L.circle([initialLat, initialLng], {
            color: '#2563eb',
            fillColor: '#3b82f6',
            fillOpacity: 0.2,
            radius: radiusVal
        }).addTo(map);

        function updateInputs(lat, lng) {
            document.getElementById('allowed_latitude').value = lat.toFixed(8);
            document.getElementById('allowed_longitude').value = lng.toFixed(8);
        }

        marker.on('dragend', function (e) {
            const position = marker.getLatLng();
            circle.setLatLng(position);
            updateInputs(position.lat, position.lng);
        });

        map.on('click', function (e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            marker.setLatLng([lat, lng]);
            circle.setLatLng([lat, lng]);
            updateInputs(lat, lng);
        });

        document.getElementById('allowed_radius').addEventListener('input', function (e) {
            const newRadius = parseInt(e.target.value) || 10;
            circle.setRadius(newRadius);
        });
    });
</script>
@endpush
