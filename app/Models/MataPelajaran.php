<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';

    // unit_id tidak boleh diubah lewat form (E21)
    protected $fillable = ['kode', 'nama', 'jam_per_minggu', 'sks'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitPendidikan::class, 'unit_id');
    }
}