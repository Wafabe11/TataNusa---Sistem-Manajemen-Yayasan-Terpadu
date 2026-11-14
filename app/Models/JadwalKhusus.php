<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class JadwalKhusus extends Model
{
    use SoftDeletes;

    protected $table = 'jadwal_khusus';

    // Semua kolom ditetapkan eksplisit di controller, tidak ada isi massal dari form

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function penugasan(): BelongsTo
    {
        return $this->belongsTo(PenugasanMengajar::class, 'penugasan_id');
    }

    public function ruang(): BelongsTo
    {
        return $this->belongsTo(Ruang::class, 'ruang_id');
    }

    /** Sesi reguler yang digantikan (boleh sudah dihapus). Kosong berarti sesi tambahan. */
    public function jadwalReguler(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_reguler_id')->withTrashed();
    }
}