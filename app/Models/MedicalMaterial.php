<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicalMaterial extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'material_code',
        'barcode',
        'name',
        'category',
        'unit',
        'stock_quantity',
        'min_stock',
        'unit_price',
        'supplier',
        'expiry_date',
        'batch_number',
        'status',
        'notes',
    ];

    protected $casts = [
        'stock_quantity' => 'integer',
        'min_stock' => 'integer',
        'unit_price' => 'decimal:2',
        'expiry_date' => 'date',
    ];

    /**
     * Cek apakah stock rendah
     */
    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->min_stock;
    }

    /**
     * Cek apakah expired
     */
    public function isExpired(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->isPast();
    }

    /**
     * Scope untuk stock rendah
     */
    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock_quantity', '<=', 'min_stock');
    }

    /**
     * Scope untuk expired
     */
    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', now());
    }
}
