<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Setting;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $today = Carbon::today()->toDateString();
        
        $attendance = Attendance::where('user_id', $user->id)
            ->where('attendance_date', $today)
            ->first();

        // Hari dalam Bahasa Indonesia
        $daysIndonesian = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];

        $currentDayName = $daysIndonesian[Carbon::now()->format('l')] ?? 'Senin';
        $todaySchedule = Schedule::where('day', $currentDayName)->first();

        $settings = Setting::first();

        return view('peserta.beranda', compact('user', 'attendance', 'todaySchedule', 'settings', 'currentDayName'));
    }
}
