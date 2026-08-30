<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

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
                return ! $date->isWeekend(); // Hari kerja biasa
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

        return view('admin.rekap.index', compact('reports', 'startDate', 'endDate', 'participantId', 'school', 'allParticipants', 'schools'));
    }

    public function exportCsv(Request $request)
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

        $fileName = 'Rekap_Absensi_PKL_' . $startDate . '_sd_' . $endDate . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($participants, $attendances, $startDate, $endDate) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM for Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'No',
                'ID Peserta',
                'Nama Peserta',
                'Sekolah / Instansi',
                'Jurusan',
                'Total Hari Kerja',
                'Hadir',
                'Izin',
                'Sakit',
                'Alpha',
                'Persentase Kehadiran (%)'
            ]);

            $no = 1;
            foreach ($participants as $p) {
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
                $percentage = round(($present / $totalDays) * 100, 1);
                if ($percentage > 100) $percentage = 100;

                fputcsv($file, [
                    $no++,
                    $p->participant_id,
                    $p->name,
                    $p->school,
                    $p->major ?? '-',
                    $totalDays,
                    $present,
                    $permission,
                    $sick,
                    $absent,
                    $percentage . '%'
                ]);
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}
