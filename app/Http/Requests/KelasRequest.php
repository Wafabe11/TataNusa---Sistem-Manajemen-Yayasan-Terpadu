<?php

namespace App\Http\Requests;

use App\Models\GuruUnit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || ! $user->isAdminUnit() || $user->unit_id === null) {
            return false;
        }

        // Saat mengubah: kelas harus milik unit admin ini (E14)
        $kelas = $this->route('kelas');

        return $kelas === null || $kelas->unit_id === $user->unit_id;
    }

    public function rules(): array
    {
        $kelas = $this->route('kelas');
        $unitId = $this->user()->unit_id;

        // Tahun ajaran kelas tidak bisa diubah setelah dibuat
        $tahunAjaranId = $kelas?->tahun_ajaran_id ?? $this->input('tahun_ajaran_id');

        $rules = [
            'nama' => [
                'required', 'string', 'max:100',
                Rule::unique('kelas', 'nama')
                    ->where('tahun_ajaran_id', $tahunAjaranId)
                    ->ignore($kelas),
            ],
            'tingkat' => ['required', 'string', 'max:20'],
            // Guru aktif di unit ini, atau wali yang sudah terpasang di kelas ini
            'wali_kelas_id' => [
                'nullable',
                Rule::exists('guru', 'id')->where(fn ($q) => $q->where(fn ($w) => $w
                    ->whereIn('id', GuruUnit::where('unit_id', $unitId)->where('is_active', true)->select('guru_id'))
                    ->orWhere('id', $kelas?->wali_kelas_id))),
            ],
        ];

        if (! $kelas) {
            $rules['tahun_ajaran_id'] = [
                'required',
                Rule::exists('tahun_ajaran', 'id')->where('unit_id', $unitId),
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'tahun_ajaran_id.required' => 'Tahun ajaran wajib dipilih.',
            'tahun_ajaran_id.exists' => 'Tahun ajaran tidak valid.',
            'nama.required' => 'Nama kelas wajib diisi.',
            'nama.unique' => 'Nama kelas ini sudah ada di tahun ajaran tersebut.',
            'tingkat.required' => 'Tingkat wajib diisi.',
            'wali_kelas_id.exists' => 'Wali kelas harus guru aktif di unit Anda.',
        ];
    }
}