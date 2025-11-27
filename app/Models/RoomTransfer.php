<?php

namespace App\Models;

use App\Enums\IsolationType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RoomTransfer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'from_room_id',
        'from_bed_id',
        'to_room_id',
        'to_bed_id',
        'transfer_date',
        'transfer_reason',
        'risk_level',
        'risk_notes',
        'requires_isolation',
        'isolation_type',
        'transferred_by',
        'notes',
    ];

    protected $casts = [
        'transfer_date' => 'datetime',
        'requires_isolation' => 'boolean',
        'isolation_type' => IsolationType::class,
    ];

    /**
     * Relasi ke pasien
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Relasi ke ruangan asal
     */
    public function fromRoom(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'from_room_id');
    }

    /**
     * Relasi ke bed asal
     */
    public function fromBed(): BelongsTo
    {
        return $this->belongsTo(Bed::class, 'from_bed_id');
    }

    /**
     * Relasi ke ruangan tujuan
     */
    public function toRoom(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'to_room_id');
    }

    /**
     * Relasi ke bed tujuan
     */
    public function toBed(): BelongsTo
    {
        return $this->belongsTo(Bed::class, 'to_bed_id');
    }

    /**
     * Relasi ke staff yang melakukan transfer
     */
    public function transferredBy(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'transferred_by');
    }

    /**
     * Hitung risiko infeksi silang berdasarkan isolasi
     */
    public function calculateRiskLevel(): string
    {
        $fromIsolation = $this->fromRoom?->isolation_type;
        $toIsolation = $this->toRoom?->isolation_type;

        // Jika dari isolasi ke non-isolasi tanpa prosedur
        if ($fromIsolation && $fromIsolation !== IsolationType::NONE && 
            (!$toIsolation || $toIsolation === IsolationType::NONE)) {
            return 'high';
        }

        // Jika dari isolasi airborne ke ruangan lain
        if ($fromIsolation === IsolationType::AIRBORNE) {
            return 'critical';
        }

        // Jika dari isolasi droplet/contact
        if (in_array($fromIsolation, [IsolationType::DROPLET, IsolationType::CONTACT])) {
            return 'medium';
        }

        return 'low';
    }
}
