<?php

namespace App\Enums;

enum Department: string
{
    case ICU = 'icu';
    case ISOLATION = 'isolation';
    case SURGERY = 'surgery';
    case ER = 'er';
    case WARD = 'ward';
    case OUTPATIENT = 'outpatient';

    public function label(): string
    {
        return match($this) {
            self::ICU => 'ICU',
            self::ISOLATION => 'Isolasi',
            self::SURGERY => 'Bedah',
            self::ER => 'IGD',
            self::WARD => 'Rawat Inap',
            self::OUTPATIENT => 'Rawat Jalan',
        };
    }
}
