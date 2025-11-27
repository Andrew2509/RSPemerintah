<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DrugStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'drug_id',
        'batch_number',
        'expiry_date',
        'quantity',
        'reserved_quantity',
        'minimum_stock',
        'maximum_stock',
        'purchase_price',
        'purchase_date',
        'supplier',
        'notes',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'quantity' => 'integer',
        'reserved_quantity' => 'integer',
        'minimum_stock' => 'integer',
        'maximum_stock' => 'integer',
        'purchase_price' => 'decimal:2',
        'purchase_date' => 'date',
    ];

    /**
     * Relasi ke drug
     */
    public function drug(): BelongsTo
    {
        return $this->belongsTo(Drug::class);
    }

    /**
     * Stok tersedia (quantity - reserved)
     */
    public function getAvailableQuantityAttribute(): int
    {
        return max(0, $this->quantity - $this->reserved_quantity);
    }

    /**
     * Cek apakah stok rendah
     */
    public function isLowStock(): bool
    {
        return $this->available_quantity <= $this->minimum_stock;
    }

    /**
     * Cek apakah sudah kadaluarsa
     */
    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    /**
     * Cek apakah akan kadaluarsa dalam X hari
     */
    public function isExpiringSoon(int $days = 30): bool
    {
        return $this->expiry_date && 
               $this->expiry_date->isFuture() && 
               $this->expiry_date->diffInDays(now()) <= $days;
    }
}
