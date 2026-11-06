<?php

namespace App\Http\Requests;

use App\Enums\Hari;
use App\Models\GuruUnit;
use App\Models\PenugasanMengajar;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || ! $user->isAdminUnit() || $user->unit_id === null) {
            return false;
        }

        // Saat mengubah: slot harus milik unit admin ini (E14)
        $jadwal = $this->route('jadwal');

        return $jadwal === null
            || (int) $jadwal->penugasan->kelas->unit_id === (int) $user->unit_id;
    }

    public function rules(): array
    {
        $unitId = (int) $this->user()->unit_id;
        $jadwal = $this->route('jadwal');          // null saat menambah
        $ruangSekarang = $jadwal?->ruang_id;

        $rules = [
            // Ruang aktif di unit ini, atau ruang yang sudah terpasang di slot ini
            'ruang_id' => [
                'required',
                Rule::exists('ruang', 'id')->where(fn ($q) => $q
                    ->where('unit_id', $unitId)
                    ->where(fn ($w) => $w->where('is_active', true)->orWhere('id', $ruangSekarang))),
            ],
            'hari' => ['required', Rule::enum(Hari::class)],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => [
                'required', 'date_format:H:i',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $mulai = (string) $this->input('jam_mulai');

                    if ($mulai !== '' && (string) $value <= $mulai) {
                        $fail('Jam selesai harus setelah jam mulai.');
                    }
                },
            ],
        ];

        // Penugasan hanya dipilih saat menambah. Mengubah slot tidak boleh mengganti penugasan.
        if ($jadwal === null) {
            $rules['penugasan_id'] = [
                'required',
                function (string $attribute, mixed $value, \Closure $fail) use ($unitId) {
                    $p = PenugasanMengajar::with(['kelas', 'tahunAjaran', 'guru', 'mataPelajaran'])->find($value);

                    if (! $p || (int) $p->kelas->unit_id !== $unitId) {
                        $fail('Penugasan tidak valid.');
                        return;
                    }

                    if (! $p->tahunAjaran->is_active) {
                        $fail('Jadwal hanya bisa dibuat untuk tahun ajaran yang sedang aktif.');
                        return;
                    }

                    $guruAktifDiUnit = GuruUnit::where('unit_id', $unitId)
                        ->where('guru_id', $p->guru_id)
                        ->where('is_active', true)
                        ->exists();

                    if (! $p->is_active || ! $p->kelas->is_active || ! $p->mataPelajaran->is_active
                        || ! $p->guru->is_active || ! $guruAktifDiUnit) {
                        $fail('Penugasan ini nonaktif, atau guru, mata pelajaran, atau kelasnya nonaktif.');
                    }
                },
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'penugasan_id.required' => 'Guru dan mata pelajaran wajib dipilih.',
            'ruang_id.required' => 'Ruang wajib dipilih.',
            'ruang_id.exists' => 'Ruang tidak valid atau nonaktif.',
            'hari.required' => 'Hari wajib dipilih.',
            'hari.enum' => 'Hari tidak valid.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid (contoh 07:30).',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid (contoh 09:00).',
        ];
    }
}