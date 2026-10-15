<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ruang extends Model
{
    protected $table = 'ruang';

    // unit_id dan is_active sengaja tidak boleh diisi dari form
    protected $fillable = ['nama_kode', 'gedung', 'kapasitas'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitPendidikan::class, 'unit_id');
    }
}