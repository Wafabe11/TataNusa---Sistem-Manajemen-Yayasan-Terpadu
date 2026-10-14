<?php

namespace App\Models;

use App\Enums\Jenjang;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UnitPendidikan extends Model
{
    protected $table = 'unit_pendidikan';

    // is_active dan yayasan_id sengaja tidak boleh diisi dari form
    protected $fillable = ['nama', 'jenjang', 'alamat'];

    protected function casts(): array
    {
        return [
            'jenjang' => Jenjang::class,
            'is_active' => 'boolean',
        ];
    }

    public function yayasan(): BelongsTo
    {
        return $this->belongsTo(Yayasan::class);
    }

    // Dipakai nanti untuk dropdown: unit nonaktif tidak muncul (F2.4)
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}