<?php

namespace App\Enums;

enum ShiftType: string
{
    case MORNING = 'morning';
    case AFTERNOON = 'afternoon';
    case NIGHT = 'night';

    public function label(): string
    {
        return match($this) {
            self::MORNING => 'Pagi',
            self::AFTERNOON => 'Siang',
            self::NIGHT => 'Malam',
        };
    }

    public function startTime(): string
    {
        return match($this) {
            self::MORNING => '07:00',
            self::AFTERNOON => '15:00',
            self::NIGHT => '23:00',
        };
    }

    public function endTime(): string
    {
        return match($this) {
            self::MORNING => '15:00',
            self::AFTERNOON => '23:00',
            self::NIGHT => '07:00',
        };
    }
}
