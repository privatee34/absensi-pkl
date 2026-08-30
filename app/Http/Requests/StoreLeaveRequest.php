<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isParticipant();
    }

    public function rules(): array
    {
        return [
            'type'       => ['required', 'in:permission,sick'],
            'date'       => ['required', 'date'],
            'reason'     => ['required', 'string', 'max:1000'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'], // max 5MB
        ];
    }

    public function messages(): array
    {
        return [
            'type.required'     => 'Jenis pengajuan wajib dipilih.',
            'type.in'           => 'Jenis pengajuan tidak valid.',
            'date.required'     => 'Tanggal pengajuan wajib diisi.',
            'date.date'         => 'Format tanggal tidak valid.',
            'reason.required'   => 'Alasan pengajuan wajib diisi.',
            'attachment.mimes'  => 'Lampiran harus berupa file gambar (JPG, PNG) atau PDF.',
            'attachment.max'    => 'Ukuran berkas lampiran tidak boleh lebih dari 5MB.',
        ];
    }
}
