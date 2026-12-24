<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PermintaanPenautanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user && $user->isAdminUnit() && $user->unit_id !== null;
    }

    public function rules(): array
    {
        return [
            'nama_guru' => ['required', 'string', 'max:255'],
            'unit_asal_id' => [
                'nullable', 'integer',
                Rule::exists('unit_pendidikan', 'id'),
                Rule::notIn([(int) $this->user()->unit_id]),
            ],
            'email' => ['nullable', 'email', 'max:255'],
            'nip_nidn' => ['nullable', 'string', 'max:50'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_guru.required' => 'Nama lengkap guru wajib diisi.',
            'unit_asal_id.exists' => 'Unit asal tidak valid.',
            'unit_asal_id.not_in' => 'Unit asal tidak boleh unit Anda sendiri.',
            'email.email' => 'Format email tidak valid.',
            'catatan.max' => 'Catatan maksimal 255 karakter.',
        ];
    }
}