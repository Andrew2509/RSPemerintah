<?php

namespace App\Models;

use App\Enums\PrescriptionStatus;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prescription extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'prescription_number',
        'patient_id',
        'doctor_id',
        'pharmacist_id',
        'prescription_date',
        'status',
        'diagnosis',
        'notes',
        'pharmacy_notes',
        'rejection_reason',
        'allergy_checked',
        'interaction_checked',
        'has_interactions',
        'has_allergy_risk',
        'validated_at',
        'dispensed_at',
    ];

    protected $casts = [
        'status' => PrescriptionStatus::class,
        'prescription_date' => 'date',
        'allergy_checked' => 'boolean',
        'interaction_checked' => 'boolean',
        'has_interactions' => 'boolean',
        'has_allergy_risk' => 'boolean',
        'validated_at' => 'datetime',
        'dispensed_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($prescription) {
            if (!$prescription->prescription_number) {
                $prescription->prescription_number = self::generatePrescriptionNumber();
            }
        });
    }

    /**
     * Generate nomor resep
     */
    public static function generatePrescriptionNumber(): string
    {
        $year = date('Y');
        $month = date('m');
        $lastPrescription = self::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderByDesc('id')
            ->first();

        $number = $lastPrescription ? (int) substr($lastPrescription->prescription_number, -4) + 1 : 1;
        return "RX{$year}{$month}" . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Relasi ke patient
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Relasi ke doctor
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'doctor_id');
    }

    /**
     * Relasi ke pharmacist
     */
    public function pharmacist(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'pharmacist_id');
    }

    /**
     * Relasi ke prescription items
     */
    public function items(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    /**
     * Scope untuk resep pending validasi
     */
    public function scopePending($query)
    {
        return $query->where('status', PrescriptionStatus::PENDING);
    }

    /**
     * Scope untuk resep yang sudah tervalidasi
     */
    public function scopeValidated($query)
    {
        return $query->where('status', PrescriptionStatus::VALIDATED);
    }
}
