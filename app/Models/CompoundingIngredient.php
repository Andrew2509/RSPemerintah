<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompoundingIngredient extends Model
{
    use HasFactory;

    protected $fillable = [
        'compounding_id',
        'drug_id',
        'batch_number',
        'quantity',
        'unit',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
    ];

    /**
     * Relasi ke compounding
     */
    public function compounding(): BelongsTo
    {
        return $this->belongsTo(Compounding::class);
    }

    /**
     * Relasi ke drug
     */
    public function drug(): BelongsTo
    {
        return $this->belongsTo(Drug::class);
    }
}
