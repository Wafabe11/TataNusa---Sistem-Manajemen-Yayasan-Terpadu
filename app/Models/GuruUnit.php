<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuruUnit extends Model
{
    protected $table = 'guru_unit';

    protected $fillable = ['guru_id', 'unit_id'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitPendidikan::class, 'unit_id');
    }
}