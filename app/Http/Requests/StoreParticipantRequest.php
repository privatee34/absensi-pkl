<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreParticipantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'       => ['required', 'string', 'min:6'],
            'participant_id' => ['required', 'string', 'max:100', 'unique:users,participant_id'],
            'school'         => ['required', 'string', 'max:255'],
            'major'          => ['nullable', 'string', 'max:255'],
            'class_name'     => ['nullable', 'string', 'max:255'],
            'phone'          => ['nullable', 'string', 'max:50'],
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
            'email.email'             => 'Format email tidak valid.',
            'email.unique'            => 'Alamat email sudah terdaftar.',
            'password.required'       => 'Kata sandi awal wajib diisi.',
            'password.min'            => 'Kata sandi minimal 6 karakter.',
            'participant_id.required' => 'ID Peserta wajib diisi.',
            'participant_id.unique'   => 'ID Peserta sudah terdaftar.',
            'school.required'         => 'Nama sekolah/instansi asal wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
            'photo.image'             => 'File foto harus berupa gambar.',
        ];
    }
}
