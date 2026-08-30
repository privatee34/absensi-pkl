<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttendanceRequest;
use App\Models\Attendance;
use App\Models\Setting;
use App\Helpers\DistanceCalculator;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function checkIn(StoreAttendanceRequest $request)
    {
        $user = auth()->user();
        $today = Carbon::today('Asia/Jakarta')->toDateString();
        $currentTime = Carbon::now('Asia/Jakarta')->format('H:i:s');

        // Check 1: User status active
        if ($user->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Akun kamu tidak aktif. Silakan hubungi pembimbing atau admin.'
            ], 403);
        }

        // Check 2: Already checked in today
        $existing = Attendance::where('user_id', $user->id)
            ->where('attendance_date', $today)
            ->first();

        if ($existing && in_array($existing->status, ['permission', 'sick'])) {
            return response()->json([
                'success' => false,
                'message' => 'Kamu memiliki status izin/sakit yang telah disetujui untuk hari ini.'
            ], 422);
        }

        if ($existing && $existing->check_in) {
            return response()->json([
                'success' => false,
                'message' => 'Kamu sudah melakukan absensi masuk hari ini.'
            ], 422);
        }

        // Check 3: Geolocation Radius Validation
        $settings = Setting::first();
        if ($settings && $settings->gps_required) {
            $userLat = (float) $request->input('latitude');
            $userLng = (float) $request->input('longitude');

            $distance = DistanceCalculator::haversineGreatCircleDistance(
                $userLat,
                $userLng,
                $settings->allowed_latitude,
                $settings->allowed_longitude
            );

            if ($distance > $settings->allowed_radius) {
                $roundedDistance = round($distance);
                return response()->json([
                    'success' => false,
                    'message' => "Kamu berada di luar area absensi PKL. Jarak kamu saat ini {$roundedDistance} meter (maksimal {$settings->allowed_radius} meter)."
                ], 422);
            }
        }

        // Save Check-in
        if ($existing) {
            $existing->update([
                'check_in'           => $currentTime,
                'check_in_latitude'  => $request->input('latitude'),
                'check_in_longitude' => $request->input('longitude'),
                'check_in_accuracy'  => $request->input('accuracy'),
                'status'             => 'present',
            ]);
        } else {
            Attendance::create([
                'user_id'            => $user->id,
                'attendance_date'    => $today,
                'check_in'           => $currentTime,
                'check_in_latitude'  => $request->input('latitude'),
                'check_in_longitude' => $request->input('longitude'),
                'check_in_accuracy'  => $request->input('accuracy'),
                'status'             => 'present',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Absensi masuk berhasil dicatat pada jam ' . Carbon::now('Asia/Jakarta')->format('H:i') . ' WIB.'
        ]);
    }

    public function checkOut(StoreAttendanceRequest $request)
    {
        $user = auth()->user();
        $today = Carbon::today('Asia/Jakarta')->toDateString();
        $currentTime = Carbon::now('Asia/Jakarta')->format('H:i:s');

        $existing = Attendance::where('user_id', $user->id)
            ->where('attendance_date', $today)
            ->first();

        // Check 1: Must have checked in first
        if (! $existing || ! $existing->check_in) {
            return response()->json([
                'success' => false,
                'message' => 'Kamu belum melakukan absensi masuk hari ini.'
            ], 422);
        }

        // Check 2: Must not have checked out already
        if ($existing->check_out) {
            return response()->json([
                'success' => false,
                'message' => 'Kamu sudah melakukan absensi pulang hari ini.'
            ], 422);
        }

        // Check 3: Geolocation Radius Validation
        $settings = Setting::first();
        if ($settings && $settings->gps_required) {
            $userLat = (float) $request->input('latitude');
            $userLng = (float) $request->input('longitude');

            $distance = DistanceCalculator::haversineGreatCircleDistance(
                $userLat,
                $userLng,
                $settings->allowed_latitude,
                $settings->allowed_longitude
            );

            if ($distance > $settings->allowed_radius) {
                $roundedDistance = round($distance);
                return response()->json([
                    'success' => false,
                    'message' => "Kamu berada di luar area absensi PKL. Jarak kamu saat ini {$roundedDistance} meter (maksimal {$settings->allowed_radius} meter)."
                ], 422);
            }
        }

        // Save Check-out
        $existing->update([
            'check_out'           => $currentTime,
            'check_out_latitude'  => $request->input('latitude'),
            'check_out_longitude' => $request->input('longitude'),
            'check_out_accuracy'  => $request->input('accuracy'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absensi pulang berhasil dicatat pada jam ' . Carbon::now('Asia/Jakarta')->format('H:i') . ' WIB.'
        ]);
    }

    public function history(Request $request)
    {
        $user = auth()->user();
        
        $query = Attendance::where('user_id', $user->id)->orderBy('attendance_date', 'desc');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('month')) {
            $monthYear = explode('-', $request->month);
            if (count($monthYear) === 2) {
                $query->whereYear('attendance_date', $monthYear[0])
                      ->whereMonth('attendance_date', $monthYear[1]);
            }
        }

        $attendances = $query->paginate(15)->withQueryString();

        return view('peserta.riwayat', compact('attendances'));
    }
}
