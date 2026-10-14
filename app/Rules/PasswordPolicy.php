<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Hash;

class PasswordPolicy implements ValidationRule
{
    public const MIN_LENGTH = 8;

    public function __construct(private ?User $user = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = (string) $value;

        if (mb_strlen($value) < self::MIN_LENGTH) {
            $fail('Password minimal ' . self::MIN_LENGTH . ' karakter.');
            return;
        }

        if (! preg_match('/\p{L}/u', $value) || ! preg_match('/\d/', $value)) {
            $fail('Password harus mengandung huruf dan angka.');
            return;
        }

        if ($this->user) {
            if (mb_strtolower($value) === mb_strtolower($this->user->username)) {
                $fail('Password tidak boleh sama dengan username.');
                return;
            }

            if (Hash::check($value, $this->user->password)) {
                $fail('Password baru tidak boleh sama dengan password saat ini.');
            }
        }
    }
}