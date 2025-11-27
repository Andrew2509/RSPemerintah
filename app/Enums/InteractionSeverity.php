<?php

namespace App\Enums;

enum InteractionSeverity: string
{
    case MILD = 'mild';
    case MODERATE = 'moderate';
    case SEVERE = 'severe';
    case CONTRAINDICATED = 'contraindicated';

    public function label(): string
    {
        return match($this) {
            self::MILD => 'Ringan',
            self::MODERATE => 'Sedang',
            self::SEVERE => 'Berat',
            self::CONTRAINDICATED => 'Kontraindikasi',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::MILD => '#10b981',
            self::MODERATE => '#f59e0b',
            self::SEVERE => '#ef4444',
            self::CONTRAINDICATED => '#dc2626',
        };
    }
}

