<?php

namespace App\Support;

use Carbon\Carbon;
use Closure;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class JadwalPekan
{
    private const URUTAN = ['SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU'];

    /** Sesi satu kelas pada satu tahun ajaran (boleh arsip, hanya untuk dilihat). */
    public static function untukKelas(int $tahunAjaranId, int $kelasId, Carbon $senin): Collection
    {
        return self::susun(
            $senin,
            fn ($q) => $q->where('p.kelas_id', $kelasId)->where('p.tahun_ajaran_id', $tahunAjaranId),
            false,
        );
    }

    /** Seluruh sesi seorang guru di tahun ajaran aktif tiap unit. */
    public static function untukGuru(int $guruId, Carbon $senin): Collection
    {
        return self::susun($senin, fn ($q) => $q->where('p.guru_id', $guruId), true);
    }

    /** Sesi yang berlaku pada tiap tanggal minggu itu: reguler yang tidak digantikan, ditambah jadwal khusus. */
    private static function susun(Carbon $senin, Closure $saring, bool $aktifSaja): Collection
    {
        $tanggal = [];
        foreach (self::URUTAN as $i => $hari) {
            $tanggal[$hari] = $senin->copy()->addDays($i)->toDateString();
        }

        $awal = $tanggal['SENIN'];
        $akhir = $tanggal['SABTU'];

        $reguler = $saring(JadwalQuery::reguler($aktifSaja))
            ->where('ta.tanggal_mulai', '<=', $akhir)
            ->where('ta.tanggal_selesai', '>=', $awal)
            ->get([
                'jadwal.id', 'jadwal.hari', 'jadwal.jam_mulai', 'jadwal.jam_selesai',
                'g.nama_lengkap as guru', 'm.id as mapel_id', 'm.nama as mapel', 'm.kode as kode',
                'k.nama as kelas', 'k.unit_id as unit_id', 'u.nama as unit', 'r.nama_kode as ruang',
                'ta.is_active as ta_aktif', 'ta.tanggal_mulai as ta_mulai', 'ta.tanggal_selesai as ta_selesai',
            ]);

        $diganti = DB::table('jadwal_khusus')
            ->whereNull('deleted_at')
            ->whereNotNull('jadwal_reguler_id')
            ->whereBetween('tanggal', [$awal, $akhir])
            ->get(['jadwal_reguler_id', 'tanggal'])
            ->mapWithKeys(fn ($r) => [$r->jadwal_reguler_id . '|' . $r->tanggal => true]);

        $events = collect();

        foreach ($reguler as $r) {
            $tgl = $tanggal[$r->hari] ?? null;

            if ($tgl === null || $tgl < $r->ta_mulai || $tgl > $r->ta_selesai || isset($diganti[$r->id . '|' . $tgl])) {
                continue;
            }

            $events->push((object) [
                'tipe' => 'reguler', 'id' => $r->id, 'tanggal' => $tgl, 'hari' => $r->hari,
                'jam_mulai' => $r->jam_mulai, 'jam_selesai' => $r->jam_selesai,
                'guru' => $r->guru, 'mapel_id' => $r->mapel_id, 'mapel' => $r->mapel, 'kode' => $r->kode,
                'kelas' => $r->kelas, 'unit_id' => $r->unit_id, 'unit' => $r->unit, 'ruang' => $r->ruang,
                'ta_aktif' => $r->ta_aktif, 'keterangan' => null, 'pengganti' => false,
            ]);
        }

        $khusus = $saring(JadwalQuery::khusus($aktifSaja))
            ->whereBetween('jadwal_khusus.tanggal', [$awal, $akhir])
            ->get([
                'jadwal_khusus.id', 'jadwal_khusus.tanggal', 'jadwal_khusus.jam_mulai', 'jadwal_khusus.jam_selesai',
                'jadwal_khusus.keterangan', 'jadwal_khusus.jadwal_reguler_id',
                'g.nama_lengkap as guru', 'm.id as mapel_id', 'm.nama as mapel', 'm.kode as kode',
                'k.nama as kelas', 'k.unit_id as unit_id', 'u.nama as unit', 'r.nama_kode as ruang',
                'ta.is_active as ta_aktif',
            ]);

        foreach ($khusus as $r) {
            $hari = JadwalKonflik::hariDariTanggal($r->tanggal);

            if ($hari === null) {
                continue;
            }

            $events->push((object) [
                'tipe' => 'khusus', 'id' => $r->id, 'tanggal' => $r->tanggal, 'hari' => $hari,
                'jam_mulai' => $r->jam_mulai, 'jam_selesai' => $r->jam_selesai,
                'guru' => $r->guru, 'mapel_id' => $r->mapel_id, 'mapel' => $r->mapel, 'kode' => $r->kode,
                'kelas' => $r->kelas, 'unit_id' => $r->unit_id, 'unit' => $r->unit, 'ruang' => $r->ruang,
                'ta_aktif' => $r->ta_aktif, 'keterangan' => $r->keterangan, 'pengganti' => $r->jadwal_reguler_id !== null,
            ]);
        }

        return $events->values();
    }
}