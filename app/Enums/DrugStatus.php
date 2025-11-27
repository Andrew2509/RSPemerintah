<?php

namespace App\Enums;

enum DrugStatus: string
{
    case AVAILABLE = 'available';
    case OUT_OF_STOCK = 'out_of_stock';
    case DISCONTINUED = 'discontinued';
    case RESTRICTED = 'restricted';

    public function label(): string
    {
        return match($this) {
            self::AVAILABLE => 'Tersedia',
            self::OUT_OF_STOCK => 'Stok Habis',
            self::DISCONTINUED => 'Tidak Diproduksi',
            self::RESTRICTED => 'Terbatas',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::AVAILABLE => '#10b981',
            self::OUT_OF_STOCK => '#ef4444',
            self::DISCONTINUED => '#6b7280',
            self::RESTRICTED => '#f59e0b',
        };
    }
}

