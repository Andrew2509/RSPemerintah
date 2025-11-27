<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabResult extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'lab_order_id',
        'lab_sample_id',
        'lab_test_id',
        'result_value',
        'result_unit',
        'result_text',
        'result_status',
        'reference_range',
        'interpretation',
        'result_date',
        'verified_at',
        'verified_by',
        'is_verified',
        'notes',
        'raw_data',
    ];

    protected $casts = [
        'result_date' => 'datetime',
        'verified_at' => 'datetime',
        'is_verified' => 'boolean',
        'raw_data' => 'array',
    ];

    /**
     * Relasi ke lab order
     */
    public function labOrder(): BelongsTo
    {
        return $this->belongsTo(LabOrder::class);
    }

    /**
     * Relasi ke lab sample
     */
    public function labSample(): BelongsTo
    {
        return $this->belongsTo(LabSample::class);
    }

    /**
     * Relasi ke lab test
     */
    public function labTest(): BelongsTo
    {
        return $this->belongsTo(LabTest::class);
    }

    /**
     * Relasi ke staff yang memverifikasi
     */
    public function verifiedByStaff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'verified_by');
    }

    /**
     * Verifikasi hasil
     */
    public function verify(int $verifiedBy): void
    {
        $this->is_verified = true;
        $this->verified_at = now();
        $this->verified_by = $verifiedBy;
        $this->save();
    }

    /**
     * Cek apakah hasil abnormal
     */
    public function isAbnormal(): bool
    {
        return in_array($this->result_status, ['abnormal', 'critical']);
    }
}
