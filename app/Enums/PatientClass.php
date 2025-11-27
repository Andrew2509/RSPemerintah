<?php

namespace App\Enums;

enum PatientClass: string
{
    case VVIP = 'vvip';
    case VIP = 'vip';
    case CLASS_1 = 'class_1';
    case CLASS_2 = 'class_2';
    case CLASS_3 = 'class_3';

    public function label(): string
    {
        return match($this) {
            self::VVIP => 'VVIP',
            self::VIP => 'VIP',
            self::CLASS_1 => 'Kelas 1',
            self::CLASS_2 => 'Kelas 2',
            self::CLASS_3 => 'Kelas 3',
        };
    }

    /**
     * Tentukan level staff yang diperlukan berdasarkan kelas pasien
     */
    public function getRequiredNurseLevel(): StaffLevel|array
    {
        return match($this) {
            self::VVIP => StaffLevel::SENIOR,
            self::VIP => StaffLevel::MIDDLE,
            self::CLASS_1, self::CLASS_2, self::CLASS_3 => [StaffLevel::MIDDLE, StaffLevel::JUNIOR],
        };
    }

    /**
     * Tentukan jenis dokter yang diperlukan
     */
    public function getRequiredDoctorType(): array
    {
        return match($this) {
            self::VVIP => ['specialist', 'sub_specialist'],
            self::VIP => ['specialist'],
            self::CLASS_1, self::CLASS_2, self::CLASS_3 => ['general', 'specialist'],
        };
    }
}
