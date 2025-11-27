<?php

namespace App\Models;

use App\Enums\DrugStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Drug extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'drug_code',
        'name',
        'generic_name',
        'description',
        'manufacturer',
        'form',
        'strength',
        'unit',
        'price',
        'status',
        'requires_prescription',
        'is_controlled',
        'is_compounding',
        'contraindications',
        'side_effects',
        'storage_conditions',
        'expiry_date',
        'is_active',
    ];

    protected $casts = [
        'status' => DrugStatus::class,
        'price' => 'decimal:2',
        'requires_prescription' => 'boolean',
        'is_controlled' => 'boolean',
        'is_compounding' => 'boolean',
        'expiry_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke drug stocks
     */
    public function stocks(): HasMany
    {
        return $this->hasMany(DrugStock::class);
    }

    /**
     * Relasi ke prescription items
     */
    public function prescriptionItems(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    /**
     * Relasi ke compounding ingredients
     */
    public function compoundingIngredients(): HasMany
    {
        return $this->hasMany(CompoundingIngredient::class);
    }

    /**
     * Interaksi dengan obat lain (drug1)
     */
    public function interactionsAsDrug1(): HasMany
    {
        return $this->hasMany(DrugInteraction::class, 'drug1_id');
    }

    /**
     * Interaksi dengan obat lain (drug2)
     */
    public function interactionsAsDrug2(): HasMany
    {
        return $this->hasMany(DrugInteraction::class, 'drug2_id');
    }

    /**
     * Semua interaksi (baik sebagai drug1 atau drug2)
     */
    public function allInteractions()
    {
        return DrugInteraction::where('drug1_id', $this->id)
            ->orWhere('drug2_id', $this->id)
            ->get();
    }

    /**
     * Cek stok tersedia
     */
    public function getAvailableStockAttribute(): int
    {
        return $this->stocks()->sum('quantity') - $this->stocks()->sum('reserved_quantity');
    }

    /**
     * Cek apakah stok tersedia
     */
    public function hasStock(int $quantity = 1): bool
    {
        return $this->available_stock >= $quantity;
    }

    /**
     * Scope untuk obat aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk obat tersedia
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', DrugStatus::AVAILABLE);
    }

    /**
     * Scope untuk obat yang bisa diracik
     */
    public function scopeCompounding($query)
    {
        return $query->where('is_compounding', true);
    }
}
