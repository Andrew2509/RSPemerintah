<?php

namespace App\Enums;

enum PrescriptionStatus: string
{
    case DRAFT = 'draft';
    case PENDING = 'pending';
    case VALIDATED = 'validated';
    case DISPENSED = 'dispensed';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match($this) {
            self::DRAFT => 'Draft',
            self::PENDING => 'Menunggu Validasi',
            self::VALIDATED => 'Tervalidasi',
            self::DISPENSED => 'Sudah Diserahkan',
            self::COMPLETED => 'Selesai',
            self::CANCELLED => 'Dibatalkan',
            self::REJECTED => 'Ditolak',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::DRAFT => '#6b7280',
            self::PENDING => '#f59e0b',
            self::VALIDATED => '#10b981',
            self::DISPENSED => '#3b82f6',
            self::COMPLETED => '#059669',
            self::CANCELLED => '#ef4444',
            self::REJECTED => '#dc2626',
        };
    }

    public static function options(): array
    {
        return array_map(
            fn($case) => ['value' => $case->value, 'label' => $case->label()],
            self::cases()
        );
    }
}

