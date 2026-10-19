<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || ! $user->isAdminUnit() || $user->unit_id === null) {
            return false;
        }

        // Saat mengubah: data harus milik unit admin ini (E14)
        $siswa = $this->route('siswa');

        return $siswa === null || $siswa->unit_id === $user->unit_id;
    }

    public function rules(): array
    {
        $siswa = $this->route('siswa');

        return [
            'nis_nim' => [
                'required', 'string', 'max:50',
                Rule::unique('siswa', 'nis_nim')
                    ->where('unit_id', $this->user()->unit_id)
                    ->ignore($siswa),
            ],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
        ];
    }

    public function messages(): array
    {
        return [
            'nis_nim.required' => 'NIS/NIM wajib diisi.',
            'nis_nim.unique' => 'NIS/NIM ini sudah terdaftar di unit Anda.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
        ];
    }
}