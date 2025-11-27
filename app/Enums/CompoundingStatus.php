<?php

namespace App\Enums;

enum CompoundingStatus: string
{
    case PENDING = 'pending';
    case PREPARING = 'preparing';
    case READY = 'ready';
    case DISPENSED = 'dispensed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Menunggu',
            self::PREPARING => 'Sedang Disiapkan',
            self::READY => 'Siap',
            self::DISPENSED => 'Sudah Diserahkan',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING => '#f59e0b',
            self::PREPARING => '#3b82f6',
            self::READY => '#10b981',
            self::DISPENSED => '#059669',
            self::CANCELLED => '#ef4444',
        };
    }
}

