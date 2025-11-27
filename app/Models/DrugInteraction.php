<?php

namespace App\Models;

use App\Enums\InteractionSeverity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DrugInteraction extends Model
{
    use HasFactory;

    protected $fillable = [
        'drug1_id',
        'drug2_id',
        'severity',
        'description',
        'mechanism',
        'management',
        'references',
        'is_active',
    ];

    protected $casts = [
        'severity' => InteractionSeverity::class,
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke drug 1
     */
    public function drug1(): BelongsTo
    {
        return $this->belongsTo(Drug::class, 'drug1_id');
    }

    /**
     * Relasi ke drug 2
     */
    public function drug2(): BelongsTo
    {
        return $this->belongsTo(Drug::class, 'drug2_id');
    }

    /**
     * Scope untuk interaksi aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
