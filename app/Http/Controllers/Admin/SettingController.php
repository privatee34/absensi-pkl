<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingsRequest;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        if (! $settings) {
            $settings = Setting::create([
                'organization_name' => 'Instansi PKL',
                'attendance_start'  => '06:00:00',
                'attendance_end'    => '09:00:00',
                'checkout_start'    => '15:00:00',
                'allowed_latitude'  => -6.20880000,
                'allowed_longitude' => 106.84560000,
                'allowed_radius'   => 200,
                'gps_required'      => true,
                'timezone'          => 'Asia/Jakarta',
            ]);
        }

        return view('admin.pengaturan.index', compact('settings'));
    }

    public function update(UpdateSettingsRequest $request)
    {
        $settings = Setting::first();
        if (! $settings) {
            $settings = new Setting();
        }

        $settings->fill([
            'organization_name' => $request->input('organization_name'),
            'attendance_start'  => $request->input('attendance_start'),
            'attendance_end'    => $request->input('attendance_end'),
            'checkout_start'    => $request->input('checkout_start'),
            'allowed_latitude'  => $request->input('allowed_latitude'),
            'allowed_longitude' => $request->input('allowed_longitude'),
            'allowed_radius'   => $request->input('allowed_radius'),
            'gps_required'      => $request->has('gps_required'),
            'timezone'          => $request->input('timezone'),
        ]);

        $settings->save();

        return back()->with('success', 'Pengaturan lokasi & absensi PKL berhasil diperbarui.');
    }
}
