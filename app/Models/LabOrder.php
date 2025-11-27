<?php

namespace App\Models;

use App\Enums\LabStatus;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabOrder extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'order_number',
        'patient_id',
        'doctor_id',
        'lab_id',
        'order_type',
        'status',
        'ordered_at',
        'collected_at',
        'expected_result_at',
        'completed_at',
        'clinical_notes',
        'rejection_reason',
        'ordered_by',
    ];

    protected $casts = [
        'status' => LabStatus::class,
        'ordered_at' => 'datetime',
        'collected_at' => 'datetime',
        'expected_result_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Relasi ke pasien
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Relasi ke dokter
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'doctor_id');
    }

    /**
     * Relasi ke lab
     */
    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class);
    }

    /**
     * Relasi ke staff yang memesan
     */
    public function orderedByStaff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'ordered_by');
    }

    /**
     * Relasi ke lab samples
     */
    public function labSamples(): HasMany
    {
        return $this->hasMany(LabSample::class);
    }

    /**
     * Relasi ke lab results
     */
    public function labResults(): HasMany
    {
        return $this->hasMany(LabResult::class);
    }

    /**
     * Generate order number
     */
    public static function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $lastOrder = self::whereDate('created_at', today())->latest()->first();
        $sequence = $lastOrder ? (int) substr($lastOrder->order_number, -4) + 1 : 1;
        return 'LAB-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
