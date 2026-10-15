<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UsernamePolicy implements ValidationRule
{
    public const MIN_LENGTH = 5;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = (string) $value;

        if (! preg_match('/^[A-Za-z0-9]+$/', $value)) {
            $fail('Username hanya boleh berisi huruf dan angka, tanpa spasi, titik, garis bawah, atau strip.');
            return;
        }

        if (strlen($value) < self::MIN_LENGTH) {
            $fail('Username minimal ' . self::MIN_LENGTH . ' karakter.');
            return;
        }

        if (! preg_match('/^[A-Z]/', $value)) {
            $fail('Huruf pertama username harus huruf kapital.');
            return;
        }

        // Hapus blok ini kalau angka hanya boleh ada, tidak wajib
        // if (! preg_match('/\d/', $value)) {
        //     $fail('Username harus mengandung angka.');
        // }
    }
}