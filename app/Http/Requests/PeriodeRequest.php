<?php

namespace App\Http\Requests;

use App\Models\TahunAjaran;
use Carbon\Carbon;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PeriodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || ! $user->isAdminUnit() || $user->unit_id === null) {
            return false;
        }

        // Saat mengubah: periode harus milik unit admin ini (E14)
        $periode = $this->route('periode');

        return $periode === null || (int) $periode->unit_id === (int) $user->unit_id;
    }

    public function rules(): array
    {
        $unitId = (int) $this->user()->unit_id;
        $periode = $this->route('periode');   // null saat menambah

        $ta = $periode
            ? $periode->tahunAjaran
            : TahunAjaran::where('unit_id', $unitId)->where('is_active', true)->first();

        $hariIni = Carbon::today()->toDateString();
        $berjalan = $periode && $periode->tanggal_mulai->lt(Carbon::today());

        $dalamTa = function (string $attribute, mixed $value, Closure $fail) use ($ta) {
            if (! $ta) {
                $fail('Unit ini belum memiliki tahun ajaran aktif.');
                return;
            }

            $t = Carbon::createFromFormat('Y-m-d', $value)->startOfDay();

            if ($t->lt($ta->tanggal_mulai->copy()->startOfDay()) || $t->gt($ta->tanggal_selesai->copy()->startOfDay())) {
                $fail("Tanggal harus di dalam rentang tahun ajaran {$ta->nama} ("
                    . $ta->tanggal_mulai->translatedFormat('d M Y') . ' sampai '
                    . $ta->tanggal_selesai->translatedFormat('d M Y') . ').');
            }
        };

        $rules = [
            'nama' => ['required', 'string', 'max:255'],
            'tanggal_selesai' => [
                'bail', 'required', 'date_format:Y-m-d',
                'after_or_equal:' . ($berjalan ? $hariIni : 'tanggal_mulai'),
                $dalamTa,
            ],
        ];

        // Periode yang sudah berjalan hanya boleh diubah nama dan tanggal selesainya
        if (! $berjalan) {
            $rules['tanggal_mulai'] = ['bail', 'required', 'date_format:Y-m-d', 'after_or_equal:' . $hariIni, $dalamTa];
            $rules['seluruh_unit'] = ['required', Rule::in(['0', '1'])];
            $rules['kelas_id'] = [Rule::requiredIf(fn () => $this->input('seluruh_unit') === '0'), 'nullable', 'array'];
            $rules['kelas_id.*'] = [
                'integer',
                Rule::exists('kelas', 'id')->where(fn ($q) => $q
                    ->where('unit_id', $unitId)
                    ->where('tahun_ajaran_id', $ta?->id ?? 0)),
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama periode wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date_format' => 'Format tanggal mulai tidak valid.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.date_format' => 'Format tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai atau sebelum hari ini.',
            'seluruh_unit.required' => 'Cakupan wajib dipilih.',
            'seluruh_unit.in' => 'Cakupan tidak valid.',
            'kelas_id.required' => 'Pilih minimal satu kelas.',
            'kelas_id.*.exists' => 'Ada kelas yang tidak valid untuk tahun ajaran aktif.',
        ];
    }
}