<?php

declare(strict_types=1);

namespace App\Enums;

enum AbsenceStatus: string
{
    case Hadir = 'hadir';
    case Sakit = 'sakit';
    case Izin = 'izin';
    case Alpha = 'alpha';
    case Terlambat = 'terlambat';

    public function label(): string
    {
        return match ($this) {
            self::Hadir => 'Hadir',
            self::Sakit => 'Sakit',
            self::Izin => 'Izin',
            self::Alpha => 'Alpha',
            self::Terlambat => 'Terlambat',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Hadir => 'success',
            self::Sakit => 'warn',
            self::Izin => 'info',
            self::Alpha => 'danger',
            self::Terlambat => 'warn',
        };
    }
}
