<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today('Asia/Jakarta')->toDateString();

        $totalParticipants = User::where('role', 'participant')->count();
        $todayAttendances = Attendance::where('attendance_date', $today)->get();

        $presentCount = $todayAttendances->where('status', 'present')->count();
        $permissionCount = $todayAttendances->where('status', 'permission')->count();
        $sickCount = $todayAttendances->where('status', 'sick')->count();
        $absentCount = $todayAttendances->where('status', 'absent')->count();

        $pendingLeaveRequests = LeaveRequest::where('status', 'pending')->count();

        $recentAttendances = Attendance::with('user')
            ->where('attendance_date', $today)
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        return view('pembimbing.beranda', compact(
            'totalParticipants',
            'presentCount',
            'permissionCount',
            'sickCount',
            'absentCount',
            'pendingLeaveRequests',
            'recentAttendances'
        ));
    }
}
