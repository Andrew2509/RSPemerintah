<?php

namespace App\Models;

use App\Enums\LabType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lab extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'lab_code',
        'lab_name',
        'lab_type',
        'address',
        'phone',
        'email',
        'api_endpoint',
        'api_key',
        'api_config',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'lab_type' => LabType::class,
        'api_config' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke lab orders
     */
    public function labOrders(): HasMany
    {
        return $this->hasMany(LabOrder::class);
    }

    /**
     * Cek apakah lab eksternal
     */
    public function isExternal(): bool
    {
        return $this->lab_type === LabType::EXTERNAL;
    }

    /**
     * Cek apakah lab internal
     */
    public function isInternal(): bool
    {
        return $this->lab_type === LabType::INTERNAL;
    }
}
