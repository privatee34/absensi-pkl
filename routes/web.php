<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

use App\Http\Controllers\Peserta\DashboardController as PesertaDashboard;
use App\Http\Controllers\Peserta\AttendanceController as PesertaAttendance;
use App\Http\Controllers\Peserta\LeaveRequestController as PesertaLeaveRequest;
use App\Http\Controllers\Peserta\ScheduleController as PesertaSchedule;
use App\Http\Controllers\Peserta\ProfileController as PesertaProfile;

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ParticipantController as AdminParticipant;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendance;
use App\Http\Controllers\Admin\LeaveRequestController as AdminLeaveRequest;
use App\Http\Controllers\Admin\ReportController as AdminReport;
use App\Http\Controllers\Admin\ScheduleController as AdminSchedule;
use App\Http\Controllers\Admin\SettingController as AdminSetting;

use App\Http\Controllers\Supervisor\DashboardController as SupervisorDashboard;
use App\Http\Controllers\Supervisor\AttendanceController as SupervisorAttendance;
use App\Http\Controllers\Supervisor\LeaveRequestController as SupervisorLeaveRequest;
use App\Http\Controllers\Supervisor\ReportController as SupervisorReport;

// Root Route - Redirect if authenticated
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->isAdmin()) return redirect()->route('admin.beranda');
        if ($user->isSupervisor()) return redirect()->route('pembimbing.beranda');
        return redirect()->route('peserta.beranda');
    }
    return redirect()->route('login');
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Pendaftaran Akun Peserta Baru
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/daftar', [RegisterController::class, 'showRegistrationForm']);
    Route::post('/daftar', [RegisterController::class, 'register']);
});

// Logout (Mendukung GET dan POST)
Route::match(['get', 'post'], '/logout', [LoginController::class, 'logout'])->name('logout');

// 1. Peserta Routes
Route::middleware(['auth', 'role:participant'])->prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/beranda', [PesertaDashboard::class, 'index'])->name('beranda');
    
    Route::post('/absensi/masuk', [PesertaAttendance::class, 'checkIn'])->name('absensi.masuk');
    Route::post('/absensi/pulang', [PesertaAttendance::class, 'checkOut'])->name('absensi.pulang');
    
    Route::get('/riwayat', [PesertaAttendance::class, 'history'])->name('riwayat');
    
    Route::get('/pengajuan', [PesertaLeaveRequest::class, 'index'])->name('pengajuan.index');
    Route::post('/pengajuan', [PesertaLeaveRequest::class, 'store'])->name('pengajuan.store');
    
    Route::get('/jadwal', [PesertaSchedule::class, 'index'])->name('jadwal');
    
    Route::get('/profil', [PesertaProfile::class, 'index'])->name('profil');
    Route::post('/profil/foto', [PesertaProfile::class, 'updatePhoto'])->name('profil.foto');
});

// 2. Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/beranda', [AdminDashboard::class, 'index'])->name('beranda');
    
    // Peserta Management
    Route::get('/peserta', [AdminParticipant::class, 'index'])->name('peserta.index');
    Route::get('/peserta/tambah', [AdminParticipant::class, 'create'])->name('peserta.create');
    Route::post('/peserta', [AdminParticipant::class, 'store'])->name('peserta.store');
    Route::get('/peserta/{participant}/edit', [AdminParticipant::class, 'edit'])->name('peserta.edit');
    Route::put('/peserta/{participant}', [AdminParticipant::class, 'update'])->name('peserta.update');
    Route::post('/peserta/{participant}/status', [AdminParticipant::class, 'toggleStatus'])->name('peserta.status');
    Route::delete('/peserta/{participant}', [AdminParticipant::class, 'destroy'])->name('peserta.destroy');

    // Monitoring Absensi
    Route::get('/absensi', [AdminAttendance::class, 'monitoring'])->name('absensi.monitoring');
    Route::get('/absensi/detail/{id}', [AdminAttendance::class, 'detail'])->name('absensi.detail');

    // Pengajuan Izin/Sakit
    Route::get('/pengajuan', [AdminLeaveRequest::class, 'index'])->name('pengajuan.index');
    Route::post('/pengajuan/{id}/setujui', [AdminLeaveRequest::class, 'approve'])->name('pengajuan.approve');
    Route::post('/pengajuan/{id}/tolak', [AdminLeaveRequest::class, 'reject'])->name('pengajuan.reject');

    // Rekap & Export
    Route::get('/rekap', [AdminReport::class, 'index'])->name('rekap.index');
    Route::get('/rekap/export', [AdminReport::class, 'exportCsv'])->name('rekap.export');

    // Jadwal
    Route::get('/jadwal', [AdminSchedule::class, 'index'])->name('jadwal.index');
    Route::put('/jadwal/{id}', [AdminSchedule::class, 'update'])->name('jadwal.update');

    // Pengaturan
    Route::get('/pengaturan', [AdminSetting::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan', [AdminSetting::class, 'update'])->name('pengaturan.update');
});

// 3. Pembimbing Routes
Route::middleware(['auth', 'role:supervisor'])->prefix('pembimbing')->name('pembimbing.')->group(function () {
    Route::get('/beranda', [SupervisorDashboard::class, 'index'])->name('beranda');
    Route::get('/absensi', [SupervisorAttendance::class, 'monitoring'])->name('absensi.monitoring');
    Route::get('/pengajuan', [SupervisorLeaveRequest::class, 'index'])->name('pengajuan.index');
    Route::post('/pengajuan/{id}/setujui', [SupervisorLeaveRequest::class, 'approve'])->name('pengajuan.approve');
    Route::post('/pengajuan/{id}/tolak', [SupervisorLeaveRequest::class, 'reject'])->name('pengajuan.reject');
    Route::get('/rekap', [SupervisorReport::class, 'index'])->name('rekap.index');
});

// Fallback Route - Mencegah Tampilan 404 Not Found
Route::fallback(function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->isAdmin()) return redirect()->route('admin.beranda');
        if ($user->isSupervisor()) return redirect()->route('pembimbing.beranda');
        return redirect()->route('peserta.beranda');
    }
    return redirect()->route('login');
});
