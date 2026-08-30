<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        $participantId = $request->input('participant_id');
        $school = $request->input('school');

        $participantsQuery = User::where('role', 'participant');

        if ($participantId) {
            $participantsQuery->where('id', $participantId);
        }

        if ($school) {
            $participantsQuery->where('school', $school);
        }

        $participants = $participantsQuery->get();

        $attendances = Attendance::whereBetween('attendance_date', [$startDate, $endDate])
            ->whereIn('user_id', $participants->pluck('id'))
            ->get();

        $reports = $participants->map(function ($p) use ($attendances, $startDate, $endDate) {
            $userAttendances = $attendances->where('user_id', $p->id);

            $present = $userAttendances->where('status', 'present')->count();
            $permission = $userAttendances->where('status', 'permission')->count();
            $sick = $userAttendances->where('status', 'sick')->count();
            $absent = $userAttendances->where('status', 'absent')->count();

            $start = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);
            $totalDays = $start->diffInDaysFiltered(function (Carbon $date) {
                return ! $date->isWeekend();
            }, $end) + 1;

            if ($totalDays <= 0) $totalDays = 1;

            $attendancePercentage = round(($present / $totalDays) * 100, 1);
            if ($attendancePercentage > 100) $attendancePercentage = 100;

            return [
                'user' => $p,
                'total_days' => $totalDays,
                'present' => $present,
                'permission' => $permission,
                'sick' => $sick,
                'absent' => $absent,
                'percentage' => $attendancePercentage,
            ];
        });

        $allParticipants = User::where('role', 'participant')->get();
        $schools = User::where('role', 'participant')->whereNotNull('school')->distinct()->pluck('school');

        return view('pembimbing.rekap.index', compact('reports', 'startDate', 'endDate', 'participantId', 'school', 'allParticipants', 'schools'));
    }
}
