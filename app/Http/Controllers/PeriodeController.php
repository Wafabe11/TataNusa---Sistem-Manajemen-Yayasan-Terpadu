<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopedToAdminUnit;
use App\Http\Requests\PeriodeRequest;
use App\Models\Kelas;
use App\Models\Periode;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PeriodeController extends Controller
{
    use ScopedToAdminUnit;

    public function index(): View
    {
        $items = Periode::with('kelas')
            ->where('unit_id', $this->unitId())
            ->orderByDesc('tanggal_mulai')
            ->paginate(30);

        return view('periode.index', [
            'items' => $items,
            'ta' => $this->taAktif(),
            'unit' => auth()->user()->unit,
        ]);
    }

    public function create(): View
    {
        $ta = $this->taAktif();

        return view('periode.form', ['ta' => $ta, 'kelasList' => $this->kelasList($ta)]);
    }

    public function store(PeriodeRequest $request): RedirectResponse
    {
        $ta = $this->taAktif();
        abort_if(! $ta, 422);

        $d = $request->validated();
        $seluruh = $d['seluruh_unit'] === '1';

        $periode = DB::transaction(function () use ($ta, $d, $seluruh) {
            $p = new Periode();
            $p->unit_id = $this->unitId();
            $p->tahun_ajaran_id = $ta->id;
            $p->nama = $d['nama'];
            $p->tanggal_mulai = $d['tanggal_mulai'];
            $p->tanggal_selesai = $d['tanggal_selesai'];
            $p->seluruh_unit = $seluruh;
            $p->dibuat_oleh = auth()->id();
            $p->save();

            if (! $seluruh) {
                $p->kelas()->sync($d['kelas_id'] ?? []);
            }

            return $p;
        });

        return redirect()->route('periode.index')->with('status',
            "Periode {$periode->nama} dibuat. Jadwal reguler dihentikan pada "
            . $periode->tanggal_mulai->translatedFormat('d M Y') . ' sampai '
            . $periode->tanggal_selesai->translatedFormat('d M Y') . '.');
    }

    public function edit(Periode $periode): View|RedirectResponse
    {
        $this->milikUnit($periode);

        if ($tolak = $this->tolak($periode)) {
            return $tolak;
        }

        $periode->load('kelas', 'tahunAjaran');

        return view('periode.form', [
            'periode' => $periode,
            'ta' => $periode->tahunAjaran,
            'kelasList' => $this->kelasList($periode->tahunAjaran),
        ]);
    }

    public function update(PeriodeRequest $request, Periode $periode): RedirectResponse
    {
        $this->milikUnit($periode);

        if ($tolak = $this->tolak($periode)) {
            return $tolak;
        }

        $d = $request->validated();
        $penuh = $periode->tanggal_mulai->gte(Carbon::today());

        DB::transaction(function () use ($periode, $d, $penuh) {
            $periode->nama = $d['nama'];
            $periode->tanggal_selesai = $d['tanggal_selesai'];

            if ($penuh) {
                $periode->tanggal_mulai = $d['tanggal_mulai'];
                $periode->seluruh_unit = $d['seluruh_unit'] === '1';
            }

            $periode->save();

            if ($penuh) {
                $periode->kelas()->sync($periode->seluruh_unit ? [] : ($d['kelas_id'] ?? []));
            }
        });

        return redirect()->route('periode.index')->with('status', "Periode {$periode->nama} berhasil diperbarui.");
    }

    public function batalkan(Request $request, Periode $periode): RedirectResponse
    {
        $this->milikUnit($periode);

        if ($periode->dibatalkan_pada) {
            return redirect()->route('periode.index')->with('error', 'Periode ini sudah dibatalkan.');
        }

        if ($periode->tanggal_mulai->lt(Carbon::today())) {
            return redirect()->route('periode.index')->with('error',
                'Periode yang sudah dimulai tidak bisa dibatalkan. Untuk mengakhirinya, ubah tanggal selesainya menjadi hari ini.');
        }

        $request->validate(
            ['alasan_batal' => ['required', 'string', 'max:255']],
            ['alasan_batal.required' => 'Alasan pembatalan wajib diisi.', 'alasan_batal.max' => 'Alasan maksimal 255 karakter.'],
        );

        $periode->dibatalkan_pada = now();
        $periode->dibatalkan_oleh = auth()->id();
        $periode->alasan_batal = $request->input('alasan_batal');
        $periode->save();

        return redirect()->route('periode.index')->with('status',
            "Periode {$periode->nama} dibatalkan. Jadwal reguler berlaku kembali pada tanggal itu.");
    }

    private function taAktif(): ?TahunAjaran
    {
        return TahunAjaran::where('unit_id', $this->unitId())->where('is_active', true)->first();
    }

    private function kelasList(?TahunAjaran $ta)
    {
        if (! $ta) {
            return collect();
        }

        return Kelas::where('unit_id', $this->unitId())
            ->where('tahun_ajaran_id', $ta->id)
            ->where('is_active', true)
            ->orderBy('nama')
            ->get(['id', 'nama', 'tingkat']);
    }

    /** Periode yang sudah dibatalkan atau sudah selesai hanya bisa dilihat. */
    private function tolak(Periode $periode): ?RedirectResponse
    {
        if ($periode->dibatalkan_pada) {
            return redirect()->route('periode.index')->with('error', 'Periode yang sudah dibatalkan tidak bisa diubah.');
        }

        if ($periode->tanggal_selesai->lt(Carbon::today())) {
            return redirect()->route('periode.index')->with('error', 'Periode yang sudah selesai tidak bisa diubah.');
        }

        return null;
    }

    /** Periode milik unit lain: 403 (E14). */
    private function milikUnit(Periode $periode): void
    {
        abort_if((int) $periode->unit_id !== $this->unitId(), 403);
    }
}