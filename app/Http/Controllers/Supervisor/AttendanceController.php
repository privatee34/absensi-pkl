<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Setting;
use App\Models\User;
use App\Helpers\DistanceCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function monitoring(Request $request)
    {
        $date = $request->input('date', Carbon::today('Asia/Jakarta')->toDateString());
        $search = $request->input('search');
        $schoolFilter = $request->input('school');
        $statusFilter = $request->input('status');

        $settings = Setting::first();

        $participantsQuery = User::where('role', 'participant');

        if ($search) {
            $participantsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('participant_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($schoolFilter) {
            $participantsQuery->where('school', $schoolFilter);
        }

        $participants = $participantsQuery->get();

        $attendances = Attendance::where('attendance_date', $date)
            ->whereIn('user_id', $participants->pluck('id'))
            ->get()
            ->keyBy('user_id');

        $monitoringData = $participants->map(function ($participant) use ($attendances, $settings) {
            $att = $attendances->get($participant->id);

            $status = $att ? $att->status : 'absent';
            $checkIn = $att ? $att->check_in : null;
            $checkOut = $att ? $att->check_out : null;

            $checkInDistance = null;
            $checkOutDistance = null;

            if ($att && $att->check_in_latitude && $att->check_in_longitude && $settings) {
                $checkInDistance = round(DistanceCalculator::haversineGreatCircleDistance(
                    $att->check_in_latitude,
                    $att->check_in_longitude,
                    $settings->allowed_latitude,
                    $settings->allowed_longitude
                ));
            }

            if ($att && $att->check_out_latitude && $att->check_out_longitude && $settings) {
                $checkOutDistance = round(DistanceCalculator::haversineGreatCircleDistance(
                    $att->check_out_latitude,
                    $att->check_out_longitude,
                    $settings->allowed_latitude,
                    $settings->allowed_longitude
                ));
            }

            return [
                'user' => $participant,
                'attendance' => $att,
                'status' => $status,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'check_in_distance' => $checkInDistance,
                'check_out_distance' => $checkOutDistance,
            ];
        });

        if ($statusFilter && $statusFilter !== 'all') {
            $monitoringData = $monitoringData->filter(function ($item) use ($statusFilter) {
                return $item['status'] === $statusFilter;
            });
        }

        $schools = User::where('role', 'participant')->whereNotNull('school')->distinct()->pluck('school');

        return view('pembimbing.absensi.monitoring', compact('monitoringData', 'date', 'search', 'schoolFilter', 'statusFilter', 'schools', 'settings'));
    }
}
