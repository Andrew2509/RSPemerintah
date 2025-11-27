<?php

namespace App\Models;

use App\Enums\CompoundingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Compounding extends Model
{
    use HasFactory;

    protected $fillable = [
        'compounding_number',
        'prescription_item_id',
        'patient_id',
        'form',
        'quantity',
        'instructions',
        'status',
        'prepared_by',
        'prepared_at',
        'ready_at',
        'dispensed_at',
        'notes',
    ];

    protected $casts = [
        'status' => CompoundingStatus::class,
        'prepared_at' => 'datetime',
        'ready_at' => 'datetime',
        'dispensed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($compounding) {
            if (!$compounding->compounding_number) {
                $compounding->compounding_number = self::generateCompoundingNumber();
            }
        });
    }

    /**
     * Generate nomor racikan
     */
    public static function generateCompoundingNumber(): string
    {
        $year = date('Y');
        $month = date('m');
        $lastCompounding = self::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderByDesc('id')
            ->first();

        $number = $lastCompounding ? (int) substr($lastCompounding->compounding_number, -4) + 1 : 1;
        return "RAC{$year}{$month}" . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Relasi ke prescription item
     */
    public function prescriptionItem(): BelongsTo
    {
        return $this->belongsTo(PrescriptionItem::class);
    }

    /**
     * Relasi ke patient
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Relasi ke staff yang menyiapkan
     */
    public function preparedBy(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'prepared_by');
    }

    /**
     * Relasi ke ingredients
     */
    public function ingredients(): HasMany
    {
        return $this->hasMany(CompoundingIngredient::class);
    }
}
