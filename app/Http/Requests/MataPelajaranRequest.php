<?php

namespace App\Http\Requests;

use App\Enums\Jenjang;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MataPelajaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || ! $user->isAdminUnit() || $user->unit_id === null) {
            return false;
        }

        // Saat mengubah: data harus milik unit admin ini (E14)
        $mapel = $this->route('mataPelajaran');

        return $mapel === null || $mapel->unit_id === $user->unit_id;
    }

    public function rules(): array
    {
        $mapel = $this->route('mataPelajaran');
        $universitas = $this->user()->unit?->jenjang === Jenjang::UNIVERSITAS;

        $rules = [
            'kode' => [
                'required', 'string', 'max:20',
                Rule::unique('mata_pelajaran', 'kode')
                    ->where('unit_id', $this->user()->unit_id)
                    ->ignore($mapel),
            ],
            'nama' => ['required', 'string', 'max:255'],
        ];

        // Universitas memakai SKS, jenjang lain memakai jam per minggu
        if ($universitas) {
            $rules['sks'] = ['required', 'integer', 'min:1', 'max:12'];
        } else {
            $rules['jam_per_minggu'] = ['required', 'integer', 'min:1', 'max:40'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'kode.required' => 'Kode wajib diisi.',
            'kode.unique' => 'Kode ini sudah dipakai mata pelajaran lain di unit Anda.',
            'nama.required' => 'Nama wajib diisi.',
            'sks.required' => 'SKS wajib diisi.',
            'sks.integer' => 'SKS harus berupa angka bulat.',
            'sks.min' => 'SKS minimal 1.',
            'sks.max' => 'SKS maksimal 12.',
            'jam_per_minggu.required' => 'Jam per minggu wajib diisi.',
            'jam_per_minggu.integer' => 'Jam per minggu harus berupa angka bulat.',
            'jam_per_minggu.min' => 'Jam per minggu minimal 1.',
            'jam_per_minggu.max' => 'Jam per minggu maksimal 40.',
        ];
    }
}