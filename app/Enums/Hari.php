<?php

namespace App\Enums;

enum Hari: string
{
    case SENIN = 'SENIN';
    case SELASA = 'SELASA';
    case RABU = 'RABU';
    case KAMIS = 'KAMIS';
    case JUMAT = 'JUMAT';
    case SABTU = 'SABTU';

    public function label(): string
    {
        return match ($this) {
            self::SENIN => 'Senin',
            self::SELASA => 'Selasa',
            self::RABU => 'Rabu',
            self::KAMIS => 'Kamis',
            self::JUMAT => 'Jumat',
            self::SABTU => 'Sabtu',
        };
    }
}