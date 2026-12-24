<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanPenautan extends Model
{
    public const MENUNGGU = 'MENUNGGU';
    public const DISETUJUI = 'DISETUJUI';
    public const DITOLAK = 'DITOLAK';
    public const DIBATALKAN = 'DIBATALKAN';

    protected $table = 'permintaan_penautan';

    // Semua kolom ditetapkan eksplisit di controller, tidak ada isi massal dari form

    protected function casts(): array
    {
        return [
            'langsung' => 'boolean',
            'diputuskan_pada' => 'datetime',
            'dibatalkan_pada' => 'datetime',
        ];
    }

    /** Unit pemohon. */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitPendidikan::class, 'unit_id');
    }

    /** Unit asal guru yang diketahui pemohon (boleh kosong). */
    public function unitAsal(): BelongsTo
    {
        return $this->belongsTo(UnitPendidikan::class, 'unit_asal_id');
    }

    public function pengaju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diajukan_oleh');
    }

    public function pemutus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diputuskan_oleh');
    }

    /** Guru yang dipilih Super Admin saat menyetujui. */
    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
}