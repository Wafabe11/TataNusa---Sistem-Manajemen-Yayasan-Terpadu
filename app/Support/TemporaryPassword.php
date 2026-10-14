<?php

namespace App\Support;

class TemporaryPassword
{
    public static function generate(int $length = 10): string
    {
        // Tanpa karakter yang mudah tertukar: 0/O, 1/l/I
        $alphabet = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $max = strlen($alphabet) - 1;

        do {
            $password = '';
            for ($i = 0; $i < $length; $i++) {
                $password .= $alphabet[random_int(0, $max)];
            }
        } while (! preg_match('/\d/', $password) || ! preg_match('/[A-Za-z]/', $password));

        return $password;
    }
}