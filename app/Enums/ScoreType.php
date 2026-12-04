<?php

declare(strict_types=1);

namespace App\Enums;

enum ScoreType: string
{
    case Tugas = 'tugas';
    case UTS = 'uts';
    case UAS = 'uas';
    case Praktik = 'praktik';
    case Sikap = 'sikap';
    case Ekstrakurikuler = 'ekstrakurikuler';
    case Kehadiran = 'kehadiran';

    public function label(): string
    {
        return match ($this) {
            self::Tugas => 'Tugas',
            self::UTS => 'UTS',
            self::UAS => 'UAS',
            self::Praktik => 'Praktik',
            self::Sikap => 'Sikap',
            self::Ekstrakurikuler => 'Ekstrakurikuler',
            self::Kehadiran => 'Kehadiran',
        };
    }
}
