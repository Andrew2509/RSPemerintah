<?php

namespace App\Enums;

enum StaffLevel: string
{
    case SENIOR = 'senior';
    case MIDDLE = 'middle';
    case JUNIOR = 'junior';

    public function label(): string
    {
        return match($this) {
            self::SENIOR => 'Senior',
            self::MIDDLE => 'Madya',
            self::JUNIOR => 'Junior',
        };
    }
}
