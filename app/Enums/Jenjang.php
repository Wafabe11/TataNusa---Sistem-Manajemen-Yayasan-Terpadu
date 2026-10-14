<?php

namespace App\Enums;

enum Jenjang: string
{
    case SD = 'SD';
    case SMP = 'SMP';
    case SMK = 'SMK';
    case UNIVERSITAS = 'UNIVERSITAS';

    public function label(): string
    {
        return match ($this) {
            self::SD => 'SD',
            self::SMP => 'SMP',
            self::SMK => 'SMK',
            self::UNIVERSITAS => 'Universitas',
        };
    }
}