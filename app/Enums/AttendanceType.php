<?php

declare(strict_types=1);

namespace App\Enums;

enum AttendanceType: string
{
    case Manual = 'manual';
    case QR = 'qr';
    case GPS = 'gps';
    case Fingerprint = 'fingerprint';
    case RFID = 'rfid';

    public function label(): string
    {
        return match ($this) {
            self::Manual => 'Manual',
            self::QR => 'QR Code',
            self::GPS => 'GPS',
            self::Fingerprint => 'Fingerprint',
            self::RFID => 'RFID',
        };
    }
}
