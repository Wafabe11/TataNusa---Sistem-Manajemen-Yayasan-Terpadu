<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Periode extends Model
{
    protected $table = 'periode';

    // Semua kolom ditetapkan eksplisit di controller, tidak ada isi massal dari form

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'seluruh_unit' => 'boolean',
            'dibatalkan_pada' => 'datetime',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitPendidikan::class, 'unit_id');
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    /** Kelas yang tercakup (hanya dipakai kalau bukan seluruh unit). */
    public function kelas(): BelongsToMany
    {
        return $this->belongsToMany(Kelas::class, 'periode_kelas', 'periode_id', 'kelas_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}