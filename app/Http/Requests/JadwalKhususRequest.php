<?php

namespace App\Http\Requests;

use App\Models\GuruUnit;
use App\Models\Jadwal;
use App\Models\JadwalKhusus;
use App\Models\PenugasanMengajar;
use App\Support\JadwalKonflik;
use Carbon\Carbon;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Support\JadwalQuery;

class JadwalKhususRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || ! $user->isAdminUnit() || $user->unit_id === null) {
            return false;
        }

        // Saat mengubah: jadwal khusus harus milik unit admin ini (E14)
        $khusus = $this->route('khusus');

        return $khusus === null
            || (int) $khusus->penugasan->kelas->unit_id === (int) $user->unit_id;
    }

    public function rules(): array
    {
        $unitId = (int) $this->user()->unit_id;
        $khusus = $this->route('khusus');   // null saat menambah

        $rules = [
            'ruang_id' => [
                'required',
                Rule::exists('ruang', 'id')->where(fn ($q) => $q
                    ->where('unit_id', $unitId)
                    ->where(fn ($w) => $w->where('is_active', true)->orWhere('id', $khusus?->ruang_id))),
            ],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => [
                'required', 'date_format:H:i',
                function (string $attribute, mixed $value, Closure $fail) {
                    $mulai = (string) $this->input('jam_mulai');

                    if ($mulai !== '' && (string) $value <= $mulai) {
                        $fail('Jam selesai harus setelah jam mulai.');
                    }
                },
            ],
            'keterangan' => ['required', 'string', 'max:255'],
        ];

        // Penugasan, tanggal, dan sesi yang digantikan hanya dipilih saat menambah
        if ($khusus === null) {
            $rules['penugasan_id'] = [
                'required',
                function (string $attribute, mixed $value, Closure $fail) use ($unitId) {
                    $p = PenugasanMengajar::with(['kelas', 'tahunAjaran', 'guru', 'mataPelajaran'])->find($value);

                    if (! $p || (int) $p->kelas->unit_id !== $unitId) {
                        $fail('Penugasan tidak valid.');
                        return;
                    }

                    if (! $p->tahunAjaran->is_active) {
                        $fail('Jadwal khusus hanya bisa dibuat untuk tahun ajaran yang sedang aktif.');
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

            $rules['tanggal'] = [
                'bail', 'required', 'date_format:Y-m-d',
                function (string $attribute, mixed $value, Closure $fail) {
                    $tanggal = Carbon::createFromFormat('Y-m-d', $value)->startOfDay();

                    if ($tanggal->lt(Carbon::today())) {
                        $fail('Tanggal tidak boleh sebelum hari ini.');
                        return;
                    }

                    if ($tanggal->dayOfWeekIso === 7) {
                        $fail('Jadwal hanya untuk hari Senin sampai Sabtu.');
                        return;
                    }

                    $p = PenugasanMengajar::with('tahunAjaran')->find($this->input('penugasan_id'));

                    if ($p) {
                        $ta = $p->tahunAjaran;

                        if ($tanggal->lt($ta->tanggal_mulai->copy()->startOfDay()) || $tanggal->gt($ta->tanggal_selesai->copy()->startOfDay())) {
                            $fail("Tanggal harus di dalam rentang tahun ajaran {$ta->nama} ("
                                . $ta->tanggal_mulai->translatedFormat('d M Y') . ' sampai '
                                . $ta->tanggal_selesai->translatedFormat('d M Y') . ').');
                        }
                    }
                },
            ];

            $rules['jadwal_reguler_id'] = [
                'nullable',
                function (string $attribute, mixed $value, Closure $fail) {
                    $p = PenugasanMengajar::find($this->input('penugasan_id'));
                    $j = Jadwal::with('penugasan')->find($value);

                    if (! $p || ! $j) {
                        $fail('Sesi reguler yang digantikan tidak valid.');
                        return;
                    }

                    if ((int) $j->penugasan->kelas_id !== (int) $p->kelas_id
                        || (int) $j->penugasan->tahun_ajaran_id !== (int) $p->tahun_ajaran_id) {
                        $fail('Sesi reguler yang digantikan harus milik kelas yang sama.');
                        return;
                    }

                    $tanggal = (string) $this->input('tanggal');

                    $periode = JadwalQuery::periodeMenghentikan((int) $this->user()->unit_id, (int) $p->kelas_id, $tanggal);

                    if ($periode) {
                        $fail("Pada tanggal ini jadwal reguler kelas dihentikan oleh periode {$periode->nama}, jadi tidak ada sesi reguler yang bisa digantikan. Kosongkan pilihan ini.");
                        return;
                    }

                    if (JadwalKonflik::hariDariTanggal($tanggal) !== $j->hari->value) {
                        $fail('Hari sesi reguler tidak cocok dengan tanggal yang dipilih.');
                        return;
                    }

                    if (JadwalKhusus::where('jadwal_reguler_id', $j->id)->where('tanggal', $tanggal)->exists()) {
                        $fail('Sesi reguler itu sudah digantikan jadwal khusus lain pada tanggal ini.');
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
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.date_format' => 'Format tanggal tidak valid.',
            'ruang_id.required' => 'Ruang wajib dipilih.',
            'ruang_id.exists' => 'Ruang tidak valid atau nonaktif.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid (contoh 07:30).',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid (contoh 09:00).',
            'keterangan.required' => 'Keterangan wajib diisi (contoh: UTS Matematika).',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
        ];
    }
}