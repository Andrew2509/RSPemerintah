<?php

namespace App\Enums;

enum LabStatus: string
{
    case PENDING = 'pending';
    case COLLECTED = 'collected';
    case IN_TRANSIT = 'in_transit';
    case RECEIVED = 'received';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
    case VERIFIED = 'verified';
    case REJECTED = 'rejected';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Menunggu',
            self::COLLECTED => 'Terkumpul',
            self::IN_TRANSIT => 'Dalam Perjalanan',
            self::RECEIVED => 'Diterima',
            self::PROCESSING => 'Sedang Diproses',
            self::COMPLETED => 'Selesai',
            self::VERIFIED => 'Terverifikasi',
            self::REJECTED => 'Ditolak',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDING => '#f59e0b',
            self::COLLECTED => '#3b82f6',
            self::IN_TRANSIT => '#8b5cf6',
            self::RECEIVED => '#10b981',
            self::PROCESSING => '#6366f1',
            self::COMPLETED => '#059669',
            self::VERIFIED => '#10b981',
            self::REJECTED => '#dc2626',
            self::CANCELLED => '#6b7280',
        };
    }
}
