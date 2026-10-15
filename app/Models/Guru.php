<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Guru extends Model
{
    protected $table = 'guru';

    // is_active sengaja tidak boleh diisi dari form
    protected $fillable = ['nip_nidn', 'nama_lengkap', 'email', 'no_telepon'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(GuruUnit::class, 'guru_id');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'guru_id');
    }

    /**
     * Guru dianggap aktif selama masih punya penugasan unit yang aktif.
     * Akun login mengikuti status ini.
     */
    public function refreshActiveState(): void
    {
        $aktif = $this->assignments()->where('is_active', true)->exists();

        $this->is_active = $aktif;
        $this->save();

        if ($user = $this->user) {
            $user->is_active = $aktif;
            $user->save();
        }
    }
}