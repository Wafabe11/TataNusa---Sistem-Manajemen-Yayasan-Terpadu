<?php

namespace App\Http\Requests;

use App\Enums\Jenjang;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UnitPendidikanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'nama' => [
                'required', 'string', 'max:255',
                Rule::unique('unit_pendidikan', 'nama')->ignore($this->route('unit')),
            ],
            'jenjang' => ['required', Rule::enum(Jenjang::class)],
            'alamat' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama unit wajib diisi.',
            'nama.unique' => 'Nama unit ini sudah dipakai.',
            'jenjang.required' => 'Jenjang wajib dipilih.',
            'jenjang.enum' => 'Jenjang tidak valid.',
        ];
    }
}