<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TahunAjaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || ! $user->isAdminUnit() || $user->unit_id === null) {
            return false;
        }

        // Saat mengubah: data harus milik unit admin ini (E14)
        $tahunAjaran = $this->route('tahunAjaran');

        return $tahunAjaran === null || $tahunAjaran->unit_id === $user->unit_id;
    }

    public function rules(): array
    {
        $tahunAjaran = $this->route('tahunAjaran');

        return [
            'nama' => [
                'required', 'string', 'max:100',
                Rule::unique('tahun_ajaran', 'nama')
                    ->where('unit_id', $this->user()->unit_id)
                    ->ignore($tahunAjaran),
            ],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama tahun ajaran wajib diisi.',
            'nama.unique' => 'Nama tahun ajaran ini sudah ada di unit Anda.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date' => 'Tanggal mulai tidak valid.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.date' => 'Tanggal selesai tidak valid.',
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ];
    }
}   