<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:255'],
            'participant_id' => ['required', 'string', 'max:100', 'unique:users,participant_id'],
            'email'          => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'       => ['required', 'string', 'min:6', 'confirmed'],
            'school'         => ['required', 'string', 'max:255'],
            'major'          => ['nullable', 'string', 'max:255'],
            'class_name'     => ['nullable', 'string', 'max:255'],
            'phone'          => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'           => 'Nama lengkap wajib diisi.',
            'participant_id.required' => 'ID Peserta / NIS / NIM wajib diisi.',
            'participant_id.unique'   => 'ID Peserta sudah terdaftar.',
            'email.required'          => 'Alamat email wajib diisi.',
            'email.email'             => 'Format alamat email tidak valid.',
            'email.unique'            => 'Alamat email sudah terdaftar dalam sistem.',
            'password.required'       => 'Kata sandi wajib diisi.',
            'password.min'            => 'Kata sandi minimal 6 karakter.',
            'password.confirmed'      => 'Konfirmasi kata sandi tidak cocok.',
            'school.required'         => 'Nama sekolah atau instansi asal wajib diisi.',
        ];
    }
}
