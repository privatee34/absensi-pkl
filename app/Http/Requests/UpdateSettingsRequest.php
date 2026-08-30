<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'organization_name' => ['required', 'string', 'max:255'],
            'attendance_start'  => ['required', 'date_format:H:i'],
            'attendance_end'    => ['required', 'date_format:H:i'],
            'checkout_start'    => ['required', 'date_format:H:i'],
            'allowed_latitude'  => ['required', 'numeric', 'between:-90,90'],
            'allowed_longitude' => ['required', 'numeric', 'between:-180,180'],
            'allowed_radius'   => ['required', 'integer', 'min:10', 'max:10000'],
            'gps_required'      => ['nullable', 'boolean'],
            'timezone'          => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'organization_name.required' => 'Nama instansi/perusahaan wajib diisi.',
            'attendance_start.required'  => 'Jam mulai absensi wajib diisi.',
            'attendance_end.required'    => 'Jam akhir absensi wajib diisi.',
            'checkout_start.required'    => 'Jam mulai absen pulang wajib diisi.',
            'allowed_latitude.required'  => 'Latitude lokasi PKL wajib diisi.',
            'allowed_longitude.required' => 'Longitude lokasi PKL wajib diisi.',
            'allowed_radius.required'   => 'Radius absensi (meter) wajib diisi.',
        ];
    }
}
