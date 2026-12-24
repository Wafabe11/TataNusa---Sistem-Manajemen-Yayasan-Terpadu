<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuruRequest;
use App\Models\Guru;
use App\Models\GuruUnit;
use App\Models\PermintaanPenautan;
use App\Models\User;
use App\Support\TemporaryPassword;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GuruController extends Controller
{
    public function index(Request $request): View
    {
        $unitId = $this->unitId();
        $cari = trim((string) $request->query('q'));

        $assignments = GuruUnit::query()
            ->join('guru', 'guru.id', '=', 'guru_unit.guru_id')
            ->where('guru_unit.unit_id', $unitId)
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('guru.nama_lengkap', 'like', "%{$cari}%")
                ->orWhere('guru.nip_nidn', 'like', "%{$cari}%")))
            ->select('guru_unit.*')
            ->orderByDesc('guru_unit.is_active')
            ->orderBy('guru.nama_lengkap')
            ->with('guru.user')
            ->get();

                // Guru yang tertaut ke lebih dari satu unit: identitas dan password hanya dikelola Super Admin (F1.18)
        $lintasIds = GuruUnit::whereIn('guru_id', $assignments->pluck('guru_id'))
            ->groupBy('guru_id')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('guru_id')
            ->all();

        return view('guru.index', [
            'assignments' => $assignments,
            'unit' => auth()->user()->unit,
            'lintasIds' => $lintasIds,
            'menunggu' => PermintaanPenautan::where('unit_id', $unitId)
                ->where('status', PermintaanPenautan::MENUNGGU)->count(),
        ]);
    }

    public function create(): View
    {
        $this->unitId();

        return view('guru.create');
    }

    public function store(GuruRequest $request): RedirectResponse
    {
        $unitId = $this->unitId();
        $unitNama = auth()->user()->unit?->nama ?? '-';
        $password = TemporaryPassword::generate();

        try {
            $kredensial = DB::transaction(function () use ($request, $unitId, $unitNama, $password) {
                $guru = Guru::create($request->safe()->only(['nip_nidn', 'nama_lengkap', 'email', 'no_telepon']));

                GuruUnit::create(['guru_id' => $guru->id, 'unit_id' => $unitId]);

                $akun = new User([
                    'name' => $guru->nama_lengkap,
                    'username' => $request->validated('username'),
                    'email' => $guru->email,
                    'password' => $password,
                ]);
                $akun->role = User::ROLE_GURU;
                $akun->guru_id = $guru->id;
                $akun->must_change_password = true;
                $akun->is_active = true;
                $akun->save();

                return [
                    'title' => 'Akun guru berhasil dibuat',
                    'name' => $guru->nama_lengkap,
                    'unit' => $unitNama,
                    'username' => $akun->username,
                    'password' => $password,
                ];
            });
        } catch (UniqueConstraintViolationException) {
            return back()->withInput()->withErrors([
                'username' => 'Data bentrok dengan akun lain yang baru saja dibuat. Silakan coba lagi.',
            ]);
        }

        return redirect()->route('guru.index')->with('credentials', $kredensial);
    }

    public function edit(Guru $guru): View
    {
        $this->assignment($guru);
        $this->abortJikaLintasUnit($guru);

        return view('guru.edit', ['guru' => $guru->load('user')]);
    }

        public function update(GuruRequest $request, Guru $guru): RedirectResponse
    {
        $this->abortJikaLintasUnit($guru);

        DB::transaction(function () use ($request, $guru) {
            $guru->update($request->safe()->only(['nip_nidn', 'nama_lengkap', 'email', 'no_telepon']));

            if ($akun = $guru->user) {
                $akun->name = $guru->nama_lengkap;
                $akun->username = $request->validated('username');
                $akun->email = $guru->email;
                $akun->save();
            }
        });

        return redirect()->route('guru.index')
            ->with('status', "Data {$guru->nama_lengkap} berhasil diperbarui.");
    }

    public function toggle(Guru $guru): RedirectResponse
    {
        $assignment = $this->assignment($guru);

        $assignment->is_active = ! $assignment->is_active;
        $assignment->save();

        $guru->refreshActiveState();

        $aksi = $assignment->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('guru.index')
            ->with('status', "{$guru->nama_lengkap} {$aksi} di unit ini.");
    }

        public function resetPassword(Guru $guru): RedirectResponse
    {
        $this->assignment($guru);
        $this->abortJikaLintasUnit($guru);

        $akun = $guru->user;
        abort_if(! $akun, 404);

        $password = TemporaryPassword::generate();

        $akun->password = $password;
        $akun->must_change_password = true;
        $akun->save();

        // Keluarkan sesi lama supaya password lama tidak bisa dipakai lagi
        DB::table('sessions')->where('user_id', $akun->id)->delete();

        return redirect()->route('guru.index')->with('credentials', [
            'title' => 'Password berhasil direset',
            'name' => $guru->nama_lengkap,
            'unit' => auth()->user()->unit?->nama ?? '-',
            'username' => $akun->username,
            'password' => $password,
        ]);
    }

    public function destroy(Request $request, Guru $guru): RedirectResponse
    {
        $assignment = $this->assignment($guru);
        $akun = $guru->user;

        if ($request->input('konfirmasi') !== ($akun?->username ?? $guru->nama_lengkap)) {
            return redirect()->route('guru.index')
                ->with('error', 'Konfirmasi username tidak cocok. Data tidak dihapus.');
        }

        if ($guru->assignments()->count() > 1) {
            return redirect()->route('guru.index')->with('error',
                "{$guru->nama_lengkap} juga terdaftar di unit lain, jadi tidak bisa dihapus. Nonaktifkan saja.");
        }

        try {
            DB::transaction(function () use ($guru, $assignment, $akun) {
                $akun?->delete();
                $assignment->delete();
                $guru->delete();
            });
        } catch (QueryException $e) {
            // 23000 = pelanggaran foreign key: guru masih dirujuk data lain
            if ((string) $e->getCode() === '23000') {
                return redirect()->route('guru.index')->with('error',
                    "{$guru->nama_lengkap} sudah memiliki riwayat data dan tidak bisa dihapus. Nonaktifkan saja.");
            }

            throw $e;
        }

        if ($akun) {
            DB::table('sessions')->where('user_id', $akun->id)->delete();
        }

        return redirect()->route('guru.index')
            ->with('status', "{$guru->nama_lengkap} dihapus permanen.");
    }

    /** Unit milik Admin Unit yang sedang login. Tanpa unit: ditolak. */
    private function unitId(): int
    {
        return (int) (auth()->user()->unit_id ?? abort(403));
    }

    /** Penugasan guru di unit ini. Guru unit lain: 403 (E14). */
    private function assignment(Guru $guru): GuruUnit
    {
        return GuruUnit::where('guru_id', $guru->id)
            ->where('unit_id', $this->unitId())
            ->first() ?? abort(403);
    }
    
    /** Guru lintas unit: identitas dan password hanya dikelola Super Admin (F1.18). */
    private function abortJikaLintasUnit(Guru $guru): void
    {
        abort_if(
            $guru->assignments()->count() > 1,
            403,
            'Guru ini terdaftar di lebih dari satu unit. Perubahan identitas dan reset password dilakukan administrator yayasan.',
        );
    }
}