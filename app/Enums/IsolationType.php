<?php

namespace App\Enums;

enum IsolationType: string
{
    case AIRBORNE = 'airborne';
    case DROPLET = 'droplet';
    case CONTACT = 'contact';
    case NONE = 'none';

    public function label(): string
    {
        return match($this) {
            self::AIRBORNE => 'Airborne',
            self::DROPLET => 'Droplet',
            self::CONTACT => 'Contact',
            self::NONE => 'Tidak Ada',
        };
    }

    public function description(): string
    {
        return match($this) {
            self::AIRBORNE => 'Isolasi udara - memerlukan ruang tekanan negatif',
            self::DROPLET => 'Isolasi droplet - memerlukan masker dan APD lengkap',
            self::CONTACT => 'Isolasi kontak - memerlukan sarung tangan dan APD',
            self::NONE => 'Tidak memerlukan isolasi',
        };
    }

    public function requiresNegativePressure(): bool
    {
        return $this === self::AIRBORNE;
    }
}
