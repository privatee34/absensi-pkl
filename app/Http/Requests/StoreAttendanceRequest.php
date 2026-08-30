<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isParticipant();
    }

    public function rules(): array
    {
        return [
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['nullable', 'numeric'],
        ];
    }

    public function messages(): array
    {
        return [
            'latitude.required'  => 'Lokasi GPS (Latitude) tidak ditemukan.',
            'latitude.numeric'   => 'Format koordinat Latitude tidak valid.',
            'longitude.required' => 'Lokasi GPS (Longitude) tidak ditemukan.',
            'longitude.numeric'  => 'Format koordinat Longitude tidak valid.',
        ];
    }
}
