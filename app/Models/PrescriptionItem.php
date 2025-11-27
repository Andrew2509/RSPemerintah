<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PrescriptionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'prescription_id',
        'drug_id',
        'quantity',
        'unit',
        'dosage',
        'instructions',
        'dispensed_quantity',
        'is_compounding',
        'compounding_id',
        'stock_status',
        'external_purchase',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'dispensed_quantity' => 'integer',
        'is_compounding' => 'boolean',
        'external_purchase' => 'boolean',
    ];

    /**
     * Relasi ke prescription
     */
    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    /**
     * Relasi ke drug
     */
    public function drug(): BelongsTo
    {
        return $this->belongsTo(Drug::class);
    }

    /**
     * Relasi ke compounding
     */
    public function compounding(): HasOne
    {
        return $this->hasOne(Compounding::class);
    }

    /**
     * Cek apakah stok tersedia
     */
    public function checkStock(): string
    {
        $availableStock = $this->drug->available_stock;
        
        if ($availableStock >= $this->quantity) {
            return 'available';
        } elseif ($availableStock > 0) {
            return 'partial';
        } else {
            return 'out_of_stock';
        }
    }

    /**
     * Update stock status
     */
    public function updateStockStatus(): void
    {
        $this->stock_status = $this->checkStock();
        $this->save();
    }
}
