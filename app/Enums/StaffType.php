<?php

namespace App\Enums;

enum StaffType: string
{
    case DOCTOR = 'doctor';
    case NURSE = 'nurse';

    public function label(): string
    {
        return match($this) {
            self::DOCTOR => 'Dokter',
            self::NURSE => 'Perawat',
        };
    }
}
