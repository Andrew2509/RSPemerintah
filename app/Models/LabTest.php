<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabTest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'test_code',
        'test_name',
        'description',
        'category',
        'specimen_type',
        'normal_range',
        'unit',
        'price',
        'processing_time_hours',
        'requires_fasting',
        'preparation_instructions',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'processing_time_hours' => 'integer',
        'requires_fasting' => 'boolean',
        'is_active' => 'boolean',
    ];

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
}
