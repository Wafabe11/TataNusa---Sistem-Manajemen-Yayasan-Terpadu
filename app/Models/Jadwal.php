<?php

namespace App\Models;

use App\Enums\Hari;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jadwal extends Model
{
    use SoftDeletes;

    protected $table = 'jadwal';

    // Semua kolom ditetapkan eksplisit di controller, tidak ada isi massal dari form

    protected function casts(): array
    {
        return ['hari' => Hari::class];
    }

    public function penugasan(): BelongsTo
    {
        return $this->belongsTo(PenugasanMengajar::class, 'penugasan_id');
    }

    public function ruang(): BelongsTo
    {
        return $this->belongsTo(Ruang::class, 'ruang_id');
    }
}