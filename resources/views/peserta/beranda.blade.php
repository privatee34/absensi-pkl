@extends('layouts.peserta')

@section('title', 'Beranda Peserta - Absensi PKL')

@section('peserta_content')
<div class="container px-3">
    <!-- Welcome Header Card -->
    <div class="card card-custom p-4 mb-4 text-white shadow-sm" style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <small class="opacity-75 text-uppercase fw-semibold tracking-wider" style="font-size: 0.75rem;">PESERTA PKL</small>
                <h4 class="fw-bold mb-1 mt-1">Selamat datang, {{ $user->name }} 👋</h4>
                <p class="mb-0 small opacity-90"><i class="bi bi-building me-1"></i> {{ $user->school ?? 'Instansi PKL' }} @if($user->class_name) • {{ $user->class_name }} @endif</p>
            </div>
            <div class="d-none d-sm-block text-end">
                @if($user->photo)
                    <img src="{{ asset('storage/' . $user->photo) }}" class="rounded-circle border border-2 border-white shadow-sm" style="width: 54px; height: 54px; object-fit: cover;">
                @else
                    <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 54px; height: 54px;">
                        <i class="bi bi-person-fill fs-2"></i>
                    </div>
                @endif
            </div>
        </div>
        <hr class="my-3 opacity-25">
        <div class="d-flex justify-content-between align-items-center small">
            <div>
                <i class="bi bi-calendar-event me-1"></i> <strong>{{ $currentDayName }}</strong>, {{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d F Y') }}
            </div>
            <div class="fw-bold fs-6 bg-white text-primary px-3 py-1 rounded-pill shadow-sm" id="realtimeClock">
                --:--:-- WIB
            </div>
        </div>
    </div>

    <!-- Attendance Status Card -->
    <div class="card card-custom p-4 mb-4 shadow-sm text-center">
        @if(! $attendance || (! $attendance->check_in && $attendance->status === 'present'))
            <!-- Belum Absen -->
            <div class="py-2">
                <span class="badge bg-warning-subtle text-warning-emphasis px-3 py-2 rounded-pill fw-semibold mb-3 d-inline-block">
                    <i class="bi bi-exclamation-circle-fill me-1"></i> Belum Absen
                </span>
                <h5 class="fw-bold text-dark mb-1">Kamu belum melakukan absensi hari ini.</h5>
                <p class="text-muted small mb-4">Pastikan berada di area lokasi PKL dan mengaktifkan izin GPS pada browser HP kamu.</p>

                <button type="button" class="btn btn-success btn-lg w-100 py-3 rounded-4 shadow fw-bold text-uppercase tracking-wider" onclick="triggerGeolocation('in')">
                    🟢 ABSEN MASUK
                </button>
            </div>

        @elseif($attendance->check_in && ! $attendance->check_out)
            <!-- Sudah Absen Masuk -->
            <div class="py-2">
                <span class="badge bg-success-subtle text-success-emphasis px-3 py-2 rounded-pill fw-semibold mb-3 d-inline-block">
                    <i class="bi bi-check-circle-fill me-1"></i> Sudah Absen Masuk ✓
                </span>
                <h6 class="text-muted mb-1">Jam Absen Masuk Kamu:</h6>
                <h2 class="fw-extrabold text-primary mb-3">{{ \Carbon\Carbon::parse($attendance->check_in)->format('H:i') }} WIB</h2>
                
                <p class="text-muted small mb-4">Tekan tombol di bawah untuk melakukan absensi pulang setelah jam kerja selesai.</p>

                <button type="button" class="btn btn-danger btn-lg w-100 py-3 rounded-4 shadow fw-bold text-uppercase tracking-wider" onclick="triggerGeolocation('out')">
                    🔴 ABSEN PULANG
                </button>
            </div>

        @elseif($attendance->check_in && $attendance->check_out)
            <!-- Absensi Hari Ini Selesai -->
            <div class="py-3">
                <span class="badge bg-primary-subtle text-primary-emphasis px-3 py-2 rounded-pill fw-semibold mb-3 d-inline-block">
                    <i class="bi bi-shield-check me-1"></i> Absensi Hari Ini Selesai ✓
                </span>
                <h5 class="fw-bold text-dark mb-3">Terima kasih atas kerja keras kamu hari ini!</h5>

                <div class="row g-3 text-start mt-2">
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-4 border">
                            <small class="text-muted d-block mb-1">Masuk</small>
                            <span class="fw-bold text-success fs-5"><i class="bi bi-box-arrow-in-right me-1"></i> {{ \Carbon\Carbon::parse($attendance->check_in)->format('H:i') }} WIB</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-light rounded-4 border">
                            <small class="text-muted d-block mb-1">Pulang</small>
                            <span class="fw-bold text-danger fs-5"><i class="bi bi-box-arrow-left me-1"></i> {{ \Carbon\Carbon::parse($attendance->check_out)->format('H:i') }} WIB</span>
                        </div>
                    </div>
                </div>

                <div class="mt-3 text-center">
                    <span class="badge bg-success px-3 py-2 rounded-pill fs-6 fw-semibold">Status: Hadir</span>
                </div>
            </div>

        @elseif(in_array($attendance->status, ['permission', 'sick']))
            <!-- Status Izin / Sakit -->
            <div class="py-3">
                <span class="badge bg-info-subtle text-info-emphasis px-3 py-2 rounded-pill fw-semibold mb-3 d-inline-block">
                    <i class="bi bi-info-circle-fill me-1"></i> Status Pengajuan Disetujui
                </span>
                <h4 class="fw-bold text-primary mb-2">
                    {{ $attendance->status === 'sick' ? '🤒 Sakit' : '📄 Izin' }}
                </h4>
                <p class="text-muted small mb-0">{{ $attendance->notes ?? 'Pengajuan kamu hari ini telah disetujui.' }}</p>
            </div>
        @endif
    </div>

    <!-- Quick Info Cards -->
    <div class="row g-3">
        <div class="col-6">
            <a href="{{ route('peserta.jadwal') }}" class="card card-custom p-3 text-decoration-none text-dark h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary-subtle text-primary p-3 rounded-4">
                        <i class="bi bi-calendar-week fs-3"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Jadwal PKL</h6>
                        <small class="text-muted">{{ $todaySchedule ? $todaySchedule->start_time . ' - ' . $todaySchedule->end_time : 'Lihat Jadwal' }}</small>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6">
            <a href="{{ route('peserta.pengajuan.index') }}" class="card card-custom p-3 text-decoration-none text-dark h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning-subtle text-warning-emphasis p-3 rounded-4">
                        <i class="bi bi-file-earmark-plus fs-3"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Izin / Sakit</h6>
                        <small class="text-muted">Kirim Pengajuan</small>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Absensi -->
<div class="modal fade" id="attendanceModal" tabindex="-1" aria-labelledby="attendanceModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="attendanceModalLabel">Konfirmasi Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center py-4 px-4">
                <div id="gpsLoadingState" class="py-3">
                    <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h6 class="fw-bold text-dark">Sedang mendeteksi lokasi...</h6>
                    <small class="text-muted">Mohon izinkan akses lokasi pada browser HP kamu.</small>
                </div>

                <div id="gpsSuccessState" class="d-none">
                    <div class="text-success mb-2">
                        <i class="bi bi-check-circle-fill display-4"></i>
                    </div>
                    <h6 class="fw-bold text-success mb-3">✓ Lokasi berhasil ditemukan</h6>

                    <div class="p-3 bg-light rounded-4 text-start mb-3 border">
                        <div class="mb-2">
                            <small class="text-muted d-block">Nama Peserta</small>
                            <span class="fw-bold text-dark">{{ $user->name }}</span>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted d-block">Tanggal</small>
                            <span class="fw-bold text-dark">{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted d-block">Waktu Server</small>
                            <span class="fw-bold text-primary fs-5" id="modalServerTime">--:-- WIB</span>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted d-block">Akurasi GPS Browser</small>
                            <span class="badge bg-secondary" id="modalGpsAccuracy">± -- meter</span>
                        </div>
                    </div>

                    <button type="button" class="btn btn-primary btn-lg w-100 rounded-4 py-3 fw-bold" id="btnConfirmAttendance" onclick="submitAttendance()">
                        Konfirmasi Absensi
                    </button>
                    <button type="button" class="btn btn-link text-muted w-100 mt-2" data-bs-dismiss="modal">
                        Batal
                    </button>
                </div>

                <div id="gpsErrorState" class="d-none">
                    <div class="text-danger mb-2">
                        <i class="bi bi-exclamation-triangle-fill display-4"></i>
                    </div>
                    <h6 class="fw-bold text-danger mb-2" id="gpsErrorMessage">Lokasi tidak dapat ditemukan.</h6>
                    <p class="small text-muted mb-4">Aktifkan izin lokasi pada browser HP lalu coba lagi.</p>
                    <button type="button" class="btn btn-secondary w-100 rounded-4 py-2 fw-semibold" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Realtime Clock WIB
    function updateClock() {
        const now = new Date();
        const options = { timeZone: 'Asia/Jakarta', hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' };
        const timeString = now.toLocaleTimeString('id-ID', options) + ' WIB';
        const clockEl = document.getElementById('realtimeClock');
        if (clockEl) clockEl.innerText = timeString;
        
        const modalClockEl = document.getElementById('modalServerTime');
        if (modalClockEl) modalClockEl.innerText = now.toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta', hour12: false, hour: '2-digit', minute: '2-digit' }) + ' WIB';
    }
    setInterval(updateClock, 1000);
    updateClock();

    let currentAttendanceType = 'in'; // 'in' or 'out'
    let currentCoords = null;
    const attendanceModal = new bootstrap.Modal(document.getElementById('attendanceModal'));

    function triggerGeolocation(type) {
        currentAttendanceType = type;
        
        // Reset states
        document.getElementById('gpsLoadingState').classList.remove('d-none');
        document.getElementById('gpsSuccessState').classList.add('d-none');
        document.getElementById('gpsErrorState').classList.add('d-none');
        
        document.getElementById('attendanceModalLabel').innerText = type === 'in' ? 'Konfirmasi Absen Masuk' : 'Konfirmasi Absen Pulang';
        attendanceModal.show();

        if (!navigator.geolocation) {
            showGpsError('Browser kamu tidak mendukung Geolocation API.');
            return;
        }

        navigator.geolocation.getCurrentPosition(
            function (position) {
                currentCoords = {
                    latitude: position.coords.latitude,
                    longitude: position.coords.longitude,
                    accuracy: position.coords.accuracy
                };

                document.getElementById('modalGpsAccuracy').innerText = `± ${Math.round(position.coords.accuracy)} meter`;
                document.getElementById('gpsLoadingState').classList.add('d-none');
                document.getElementById('gpsSuccessState').classList.remove('d-none');
            },
            function (error) {
                let msg = 'Lokasi tidak dapat ditemukan. Aktifkan izin lokasi pada browser lalu coba lagi.';
                if (error.code === error.PERMISSION_DENIED) {
                    msg = 'Izin lokasi ditolak oleh pengguna. Aktifkan izin lokasi browser di pengaturan HP.';
                } else if (error.code === error.POSITION_UNAVAILABLE) {
                    msg = 'Informasi lokasi GPS tidak tersedia.';
                } else if (error.code === error.TIMEOUT) {
                    msg = 'Waktu permintaan lokasi GPS habis. Silakan coba lagi.';
                }
                showGpsError(msg);
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    }

    function showGpsError(msg) {
        document.getElementById('gpsLoadingState').classList.add('d-none');
        document.getElementById('gpsSuccessState').classList.add('d-none');
        document.getElementById('gpsErrorMessage').innerText = msg;
        document.getElementById('gpsErrorState').classList.remove('d-none');
    }

    function submitAttendance() {
        if (!currentCoords) {
            alert('Lokasi GPS belum tersedia.');
            return;
        }

        const confirmBtn = document.getElementById('btnConfirmAttendance');
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> Menyimpan absensi...';

        const endpoint = currentAttendanceType === 'in' 
            ? "{{ route('peserta.absensi.masuk') }}" 
            : "{{ route('peserta.absensi.pulang') }}";

        fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify(currentCoords)
        })
        .then(response => response.json().then(data => ({ status: response.status, body: data })))
        .then(res => {
            if (res.body.success) {
                alert('✓ ' + res.body.message);
                window.location.reload();
            } else {
                alert('✕ ' + (res.body.message || 'Terjadi kesalahan pada server. Silakan coba lagi.'));
                confirmBtn.disabled = false;
                confirmBtn.innerText = 'Konfirmasi Absensi';
            }
        })
        .catch(err => {
            console.error(err);
            alert('✕ Terjadi kesalahan koneksi atau server. Silakan coba lagi.');
            confirmBtn.disabled = false;
            confirmBtn.innerText = 'Konfirmasi Absensi';
        });
    }
</script>
@endpush
