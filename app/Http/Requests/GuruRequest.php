<?php

namespace App\Http\Requests;

use App\Models\GuruUnit;
use App\Rules\UsernamePolicy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuruRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || ! $user->isAdminUnit() || $user->unit_id === null) {
            return false;
        }

        // Saat mengubah: guru harus terdaftar di unit admin ini (E14)
        $guru = $this->route('guru');

        return $guru === null
            || GuruUnit::where('guru_id', $guru->id)->where('unit_id', $user->unit_id)->exists();
    }

    public function rules(): array
    {
        $guru = $this->route('guru');   // null saat menambah
        $akun = $guru?->user;

        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nip_nidn' => ['nullable', 'string', 'max:50', Rule::unique('guru', 'nip_nidn')->ignore($guru)],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('guru', 'email')->ignore($guru),
                Rule::unique('users', 'email')->ignore($akun),
            ],
            'no_telepon' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'username' => [
                'required', 'string', 'max:100',
                new UsernamePolicy,
                Rule::unique('users', 'username')->ignore($akun),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nip_nidn.unique' => 'NIP/NIDN ini sudah terdaftar. Jika guru ini juga mengajar di unit Anda, hubungi administrator yayasan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Jika guru ini juga mengajar di unit Anda, hubungi administrator yayasan.',
            'no_telepon.regex' => 'Nomor telepon hanya boleh berisi angka, tanda +, strip, dan spasi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username ini sudah dipakai akun lain.',
        ];
    }
}