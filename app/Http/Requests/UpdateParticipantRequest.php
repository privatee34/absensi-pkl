<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateParticipantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $userId = $this->route('participant');

        return [
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password'       => ['nullable', 'string', 'min:6'],
            'participant_id' => ['required', 'string', 'max:100', Rule::unique('users', 'participant_id')->ignore($userId)],
            'school'         => ['required', 'string', 'max:255'],
            'major'          => ['nullable', 'string', 'max:255'],
            'class_name'     => ['nullable', 'string', 'max:255'],
            'phone'          => ['nullable', 'string', 'max:50'],
            'status'         => ['required', 'in:active,inactive'],
            'start_date'     => ['nullable', 'date'],
            'end_date'       => ['nullable', 'date', 'after_or_equal:start_date'],
            'photo'          => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'           => 'Nama peserta wajib diisi.',
            'email.required'          => 'Alamat email wajib diisi.',
            'email.unique'            => 'Alamat email sudah terdaftar.',
            'participant_id.required' => 'ID Peserta wajib diisi.',
            'participant_id.unique'   => 'ID Peserta sudah terdaftar.',
            'school.required'         => 'Nama sekolah wajib diisi.',
            'status.required'         => 'Status peserta wajib dipilih.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ];
    }
}
