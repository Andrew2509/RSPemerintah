<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bed extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'room_id',
        'bed_number',
        'status',
        'current_patient_id',
        'occupied_at',
        'vacated_at',
        'notes',
    ];

    protected $casts = [
        'occupied_at' => 'datetime',
        'vacated_at' => 'datetime',
    ];

    /**
     * Relasi ke room
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Relasi ke pasien saat ini
     */
    public function currentPatient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'current_patient_id');
    }

    /**
     * Relasi ke room transfers dari bed ini
     */
    public function transfersFrom(): HasMany
    {
        return $this->hasMany(RoomTransfer::class, 'from_bed_id');
    }

    /**
     * Relasi ke room transfers ke bed ini
     */
    public function transfersTo(): HasMany
    {
        return $this->hasMany(RoomTransfer::class, 'to_bed_id');
    }

    /**
     * Assign pasien ke bed
     */
    public function assignPatient(int $patientId): void
    {
        $this->current_patient_id = $patientId;
        $this->status = 'occupied';
        $this->occupied_at = now();
        $this->save();

        // Update room available beds
        $this->room->updateAvailableBeds();
    }

    /**
     * Vacate bed (kosongkan)
     */
    public function vacate(): void
    {
        $this->current_patient_id = null;
        $this->status = 'available';
        $this->vacated_at = now();
        $this->save();

        // Update room available beds
        $this->room->updateAvailableBeds();
    }

    /**
     * Cek apakah bed tersedia
     */
    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    /**
     * Cek apakah bed terisi
     */
    public function isOccupied(): bool
    {
        return $this->status === 'occupied' && $this->current_patient_id !== null;
    }
}
