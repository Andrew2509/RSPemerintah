<?php

namespace App\Models;

use App\Enums\IsolationType;
use App\Enums\RoomType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'room_number',
        'room_name',
        'room_type',
        'isolation_type',
        'has_negative_pressure',
        'has_positive_pressure',
        'total_beds',
        'available_beds',
        'daily_rate',
        'status',
        'notes',
    ];

    protected $casts = [
        'room_type' => RoomType::class,
        'isolation_type' => IsolationType::class,
        'has_negative_pressure' => 'boolean',
        'has_positive_pressure' => 'boolean',
        'total_beds' => 'integer',
        'available_beds' => 'integer',
        'daily_rate' => 'decimal:2',
    ];

    /**
     * Relasi ke beds
     */
    public function beds(): HasMany
    {
        return $this->hasMany(Bed::class);
    }

    /**
     * Relasi ke room transfers (dari ruangan ini)
     */
    public function transfersFrom(): HasMany
    {
        return $this->hasMany(RoomTransfer::class, 'from_room_id');
    }

    /**
     * Relasi ke room transfers (ke ruangan ini)
     */
    public function transfersTo(): HasMany
    {
        return $this->hasMany(RoomTransfer::class, 'to_room_id');
    }

    /**
     * Update available beds count
     */
    public function updateAvailableBeds(): void
    {
        $this->available_beds = $this->beds()
            ->where('status', 'available')
            ->count();
        $this->save();
    }

    /**
     * Cek apakah ruangan penuh
     */
    public function isFull(): bool
    {
        return $this->available_beds <= 0;
    }

    /**
     * Cek apakah ada tempat tidur tersedia
     */
    public function hasAvailableBed(): bool
    {
        return $this->available_beds > 0;
    }

    /**
     * Get bed yang tersedia
     */
    public function getAvailableBed(): ?Bed
    {
        return $this->beds()
            ->where('status', 'available')
            ->first();
    }

    /**
     * Cek apakah ruangan memerlukan isolasi
     */
    public function requiresIsolation(): bool
    {
        return $this->isolation_type !== IsolationType::NONE || $this->room_type->requiresIsolation();
    }
}
