<?php

declare(strict_types=1);

namespace App\Enums;

enum StudentStatus: string
{
    case Aktif = 'aktif';
    case Alumni = 'alumni';
    case Keluar = 'keluar';
    case Mutasi = 'mutasi';

    public function label(): string
    {
        return match ($this) {
            self::Aktif => 'Aktif',
            self::Alumni => 'Alumni',
            self::Keluar => 'Keluar',
            self::Mutasi => 'Mutasi',
        };
    }
}
