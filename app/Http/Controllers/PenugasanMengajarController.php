<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopedToAdminUnit;
use App\Http\Requests\PenugasanMengajarRequest;
use App\Models\Guru;
use App\Models\GuruUnit;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PenugasanMengajar;
use App\Models\TahunAjaran;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenugasanMengajarController extends Controller
{
    use ScopedToAdminUnit;

    public function index(Request $request): View
    {
        $unitId = $this->unitId();
        $tahunAjarans = $this->tahunAjarans();

        // Bawaan: tahun ajaran aktif, atau yang terbaru jika tidak ada yang aktif
        $dipilih = $tahunAjarans->firstWhere('id', (int) $request->query('ta')) ?? $tahunAjarans->first();
        $cari = trim((string) $request->query('q'));

        $items = $dipilih
            ? PenugasanMengajar::query()
                ->join('guru', 'guru.id', '=', 'penugasan_mengajar.guru_id')
                ->join('mata_pelajaran', 'mata_pelajaran.id', '=', 'penugasan_mengajar.mata_pelajaran_id')
                ->join('kelas', 'kelas.id', '=', 'penugasan_mengajar.kelas_id')
                ->where('kelas.unit_id', $unitId)
                ->where('penugasan_mengajar.tahun_ajaran_id', $dipilih->id)
                ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                    ->where('guru.nama_lengkap', 'like', "%{$cari}%")
                    ->orWhere('mata_pelajaran.nama', 'like', "%{$cari}%")
                    ->orWhere('mata_pelajaran.kode', 'like', "%{$cari}%")
                    ->orWhere('kelas.nama', 'like', "%{$cari}%")))
                ->select('penugasan_mengajar.*')
                ->orderByDesc('penugasan_mengajar.is_active')
                ->orderBy('guru.nama_lengkap')
                ->orderBy('mata_pelajaran.nama')
                ->orderBy('kelas.nama')
                ->with(['guru', 'mataPelajaran', 'kelas'])
                ->paginate(30)
                ->withQueryString()
            : null;

        return view('penugasan.index', [
            'items' => $items,
            'tahunAjarans' => $tahunAjarans,
            'dipilih' => $dipilih,
            'unit' => auth()->user()->unit,
        ]);
    }

    public function create(Request $request): View
    {
        $unitId = $this->unitId();
        $tahunAjarans = $this->tahunAjarans();
        $ta = (int) $request->query('ta') ?: $tahunAjarans->firstWhere('is_active', true)?->id;

        $guruList = Guru::where('is_active', true)
            ->whereIn('id', GuruUnit::where('unit_id', $unitId)->where('is_active', true)->select('guru_id'))
            ->orderBy('nama_lengkap')
            ->get();

        $mapelList = MataPelajaran::where('unit_id', $unitId)->where('is_active', true)->orderBy('nama')->get();

        $kelasList = Kelas::where('unit_id', $unitId)->where('is_active', true)
            ->orderBy('nama')
            ->get(['id', 'nama', 'tingkat', 'tahun_ajaran_id']);

        return view('penugasan.create', [
            'tahunAjarans' => $tahunAjarans,
            'taDipilih' => $ta,
            'guruList' => $guruList,
            'mapelList' => $mapelList,
            'kelasList' => $kelasList,
        ]);
    }

    public function store(PenugasanMengajarRequest $request): RedirectResponse
    {
        $v = $request->validated();
        $guruId = (int) $v['guru_id'];
        $mapelId = (int) $v['mata_pelajaran_id'];
        $taId = (int) $v['tahun_ajaran_id'];
        $kelasIds = collect($v['kelas_id'])->map(fn ($x) => (int) $x)->unique()->values();

        $baru = 0;
        $diaktifkan = 0;
        $sudahAda = 0;

        try {
            DB::transaction(function () use ($guruId, $mapelId, $taId, $kelasIds, &$baru, &$diaktifkan, &$sudahAda) {
                // Kunci tahun ajaran supaya dua permintaan bersamaan tidak membuat penugasan ganda
                TahunAjaran::whereKey($taId)->lockForUpdate()->first();

                foreach ($kelasIds as $kelasId) {
                    $ada = PenugasanMengajar::where('guru_id', $guruId)
                        ->where('mata_pelajaran_id', $mapelId)
                        ->where('kelas_id', $kelasId)
                        ->where('tahun_ajaran_id', $taId)
                        ->first();

                    if ($ada) {
                        if (! $ada->is_active) {
                            $ada->is_active = true;
                            $ada->save();
                            $diaktifkan++;
                        } else {
                            $sudahAda++;
                        }

                        continue;
                    }

                    $p = new PenugasanMengajar();
                    $p->guru_id = $guruId;
                    $p->mata_pelajaran_id = $mapelId;
                    $p->kelas_id = $kelasId;
                    $p->tahun_ajaran_id = $taId;
                    $p->is_active = true;
                    $p->save();
                    $baru++;
                }
            });
        } catch (UniqueConstraintViolationException) {
            return back()->withInput()->with('error', 'Data bentrok dengan penugasan yang baru saja dibuat. Silakan coba lagi.');
        }

        $bagian = [];

        if ($baru > 0) {
            $bagian[] = "{$baru} penugasan ditambahkan";
        }
        if ($diaktifkan > 0) {
            $bagian[] = "{$diaktifkan} diaktifkan kembali";
        }
        if ($sudahAda > 0) {
            $bagian[] = "{$sudahAda} dilewati karena sudah ada";
        }

        return redirect()->route('penugasan-mengajar.index', ['ta' => $taId])
            ->with('status', ucfirst(implode(', ', $bagian)) . '.');
    }

    public function status(PenugasanMengajar $penugasan): RedirectResponse
    {
        $this->milikUnit($penugasan);

        $kembali = redirect()->route('penugasan-mengajar.index', ['ta' => $penugasan->tahun_ajaran_id]);

        if (! $penugasan->is_active) {
            $penugasan->load('guru', 'mataPelajaran', 'kelas');

            $guruAktif = $penugasan->guru->is_active
                && GuruUnit::where('unit_id', $this->unitId())
                    ->where('guru_id', $penugasan->guru_id)
                    ->where('is_active', true)
                    ->exists();

            if (! $guruAktif || ! $penugasan->mataPelajaran->is_active || ! $penugasan->kelas->is_active) {
                return $kembali->with('error',
                    'Penugasan tidak bisa diaktifkan karena guru, mata pelajaran, atau kelasnya sedang nonaktif. Aktifkan dulu yang bersangkutan.');
            }
        }

        $penugasan->is_active = ! $penugasan->is_active;
        $penugasan->save();

        return $kembali->with('status', $penugasan->is_active ? 'Penugasan diaktifkan.' : 'Penugasan dinonaktifkan.');
    }

    public function destroy(PenugasanMengajar $penugasan): RedirectResponse
    {
        $this->milikUnit($penugasan);

        $kembali = redirect()->route('penugasan-mengajar.index', ['ta' => $penugasan->tahun_ajaran_id]);

        try {
            $penugasan->delete();
        } catch (QueryException $e) {
            // 23000 = pelanggaran foreign key: penugasan sudah dipakai data lain (misalnya jadwal)
            if ((string) $e->getCode() === '23000') {
                return $kembali->with('error',
                    'Penugasan ini sudah dipakai data lain (misalnya jadwal) dan tidak bisa dihapus. Nonaktifkan saja.');
            }

            throw $e;
        }

        return $kembali->with('status', 'Penugasan dihapus.');
    }

    private function tahunAjarans()
    {
        return TahunAjaran::where('unit_id', $this->unitId())
            ->orderByDesc('is_active')
            ->orderByDesc('tanggal_mulai')
            ->get();
    }

    /** Penugasan di unit lain: 403 (E14). Unit penugasan ditentukan lewat kelasnya. */
    private function milikUnit(PenugasanMengajar $penugasan): void
    {
        $unitKelas = Kelas::where('id', $penugasan->kelas_id)->value('unit_id');

        abort_if((int) $unitKelas !== $this->unitId(), 403);
    }
}