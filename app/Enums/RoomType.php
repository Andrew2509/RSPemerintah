<?php

namespace App\Enums;

enum RoomType: string
{
    case ISOLATION = 'isolation';
    case ICU = 'icu';
    case NICU = 'nicu';
    case HD = 'hd';
    case SURGERY_ELECTIVE = 'surgery_elective';
    case SURGERY_EMERGENCY = 'surgery_emergency';
    case WARD = 'ward';
    case OUTPATIENT = 'outpatient';

    public function label(): string
    {
        return match($this) {
            self::ISOLATION => 'Ruang Isolasi',
            self::ICU => 'ICU',
            self::NICU => 'NICU',
            self::HD => 'Ruang HD (Hemodialisa)',
            self::SURGERY_ELECTIVE => 'Ruang Bedah Elektif',
            self::SURGERY_EMERGENCY => 'Ruang Bedah Emergensi',
            self::WARD => 'Rawat Inap',
            self::OUTPATIENT => 'Rawat Jalan',
        };
    }

    public function requiresIsolation(): bool
    {
        return $this === self::ISOLATION;
    }

    public function requiresNegativePressure(): bool
    {
        return in_array($this, [self::ISOLATION, self::ICU, self::NICU]);
    }
}
