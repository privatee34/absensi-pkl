<?php

namespace App\Http\Controllers\Admin;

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
        $activeParticipants = User::where('role', 'participant')->where('status', 'active')->count();

        $todayAttendances = Attendance::where('attendance_date', $today)->get();

        $presentCount = $todayAttendances->where('status', 'present')->count();
        $permissionCount = $todayAttendances->where('status', 'permission')->count();
        $sickCount = $todayAttendances->where('status', 'sick')->count();
        $absentCount = $todayAttendances->where('status', 'absent')->count();

        $checkedInCount = $todayAttendances->whereNotNull('check_in')->count();
        $notCheckedInCount = max(0, $activeParticipants - $checkedInCount - $permissionCount - $sickCount);

        $pendingLeaveRequests = LeaveRequest::where('status', 'pending')->count();

        $recentAttendances = Attendance::with('user')
            ->where('attendance_date', $today)
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.beranda', compact(
            'totalParticipants',
            'activeParticipants',
            'presentCount',
            'permissionCount',
            'sickCount',
            'absentCount',
            'checkedInCount',
            'notCheckedInCount',
            'pendingLeaveRequests',
            'recentAttendances'
        ));
    }
}
