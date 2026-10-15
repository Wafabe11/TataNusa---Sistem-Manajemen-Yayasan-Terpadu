<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RuangRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || ! $user->isAdminUnit() || $user->unit_id === null) {
            return false;
        }

        // Saat mengubah: ruang harus milik unit admin ini (E14)
        $ruang = $this->route('ruang');

        return $ruang === null || $ruang->unit_id === $user->unit_id;
    }

    public function rules(): array
    {
        $ruang = $this->route('ruang');

        return [
            'nama_kode' => [
                'required', 'string', 'max:100',
                Rule::unique('ruang', 'nama_kode')
                    ->where('unit_id', $this->user()->unit_id)
                    ->ignore($ruang),
            ],
            'gedung' => ['nullable', 'string', 'max:100'],
            'kapasitas' => ['nullable', 'integer', 'min:1', 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_kode.required' => 'Nama atau kode ruang wajib diisi.',
            'nama_kode.unique' => 'Nama atau kode ruang ini sudah ada di unit Anda.',
            'kapasitas.integer' => 'Kapasitas harus berupa angka bulat.',
            'kapasitas.min' => 'Kapasitas minimal 1.',
            'kapasitas.max' => 'Kapasitas maksimal 10000.',
        ];
    }
}