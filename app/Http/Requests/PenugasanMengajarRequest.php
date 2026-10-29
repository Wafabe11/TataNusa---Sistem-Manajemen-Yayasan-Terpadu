<?php

namespace App\Http\Requests;

use App\Models\GuruUnit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PenugasanMengajarRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user && $user->isAdminUnit() && $user->unit_id !== null;
    }

    public function rules(): array
    {
        $unitId = $this->user()->unit_id;

        return [
            'tahun_ajaran_id' => [
                'required',
                Rule::exists('tahun_ajaran', 'id')->where('unit_id', $unitId),
            ],
            // Guru aktif, dan aktif di unit ini
            'guru_id' => [
                'required',
                Rule::exists('guru', 'id')->where(fn ($q) => $q
                    ->where('is_active', true)
                    ->whereIn('id', GuruUnit::where('unit_id', $unitId)->where('is_active', true)->select('guru_id'))),
            ],
            'mata_pelajaran_id' => [
                'required',
                Rule::exists('mata_pelajaran', 'id')->where('unit_id', $unitId)->where('is_active', true),
            ],
            'kelas_id' => ['required', 'array', 'min:1'],
            // Kelas aktif milik unit ini, di tahun ajaran yang dipilih
            'kelas_id.*' => [
                'integer',
                Rule::exists('kelas', 'id')
                    ->where('unit_id', $unitId)
                    ->where('is_active', true)
                    ->where('tahun_ajaran_id', $this->input('tahun_ajaran_id')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'tahun_ajaran_id.required' => 'Tahun ajaran wajib dipilih.',
            'tahun_ajaran_id.exists' => 'Tahun ajaran tidak valid.',
            'guru_id.required' => 'Guru wajib dipilih.',
            'guru_id.exists' => 'Guru tidak valid atau tidak aktif di unit Anda.',
            'mata_pelajaran_id.required' => 'Mata pelajaran wajib dipilih.',
            'mata_pelajaran_id.exists' => 'Mata pelajaran tidak valid atau nonaktif.',
            'kelas_id.required' => 'Pilih minimal satu kelas.',
            'kelas_id.min' => 'Pilih minimal satu kelas.',
            'kelas_id.*.exists' => 'Ada kelas yang tidak valid untuk tahun ajaran yang dipilih.',
        ];
    }
}