<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SterilizationRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'batch_number',
        'sterilization_method',
        'sterilization_date',
        'expiry_date',
        'equipment_items',
        'sterilized_by',
        'status',
        'returned_to_cssd_at',
        'notes',
    ];

    protected $casts = [
        'sterilization_date' => 'datetime',
        'expiry_date' => 'datetime',
        'equipment_items' => 'array',
        'returned_to_cssd_at' => 'datetime',
    ];

    /**
     * Relasi ke staff yang melakukan sterilisasi
     */
    public function sterilizedBy(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'sterilized_by');
    }

    /**
     * Relasi ke medical procedures yang menggunakan batch ini
     */
    public function medicalProcedures(): HasMany
    {
        return $this->hasMany(MedicalProcedure::class);
    }

    /**
     * Cek apakah batch sudah expired
     */
    public function isExpired(): bool
    {
        return $this->expiry_date->isPast();
    }

    /**
     * Schedule pengembalian ke CSSD
     */
    public function scheduleReturnToCSSD(): void
    {
        $this->status = 'returned_to_cssd';
        $this->returned_to_cssd_at = now();
        $this->save();
    }
}
