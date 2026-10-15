<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'SUPER_ADMIN';
    public const ROLE_ADMIN_UNIT = 'ADMIN_UNIT';
    public const ROLE_GURU = 'GURU';

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isAdminUnit(): bool
    {
        return $this->role === self::ROLE_ADMIN_UNIT;
    }

    public function isAdmin(): bool
    {
        return $this->isSuperAdmin() || $this->isAdminUnit();
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitPendidikan::class, 'unit_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

        /** Admin Unit di unit yang nonaktif: boleh melihat, tidak boleh mengubah data. */
    public function isUnitReadOnly(): bool
    {
        return $this->isAdminUnit() && $this->unit !== null && ! $this->unit->is_active;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}