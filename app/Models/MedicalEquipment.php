<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicalEquipment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'equipment_code',
        'barcode',
        'name',
        'equipment_type',
        'brand',
        'model',
        'serial_number',
        'is_iot_enabled',
        'iot_device_id',
        'status',
        'current_patient_id',
        'attached_at',
        'detached_at',
        'iot_data',
        'last_iot_update',
        'notes',
    ];

    protected $casts = [
        'is_iot_enabled' => 'boolean',
        'attached_at' => 'datetime',
        'detached_at' => 'datetime',
        'iot_data' => 'array',
        'last_iot_update' => 'datetime',
    ];

    /**
     * Relasi ke pasien saat ini
     */
    public function currentPatient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'current_patient_id');
    }

    /**
     * Cek apakah sedang digunakan
     */
    public function isInUse(): bool
    {
        return $this->status === 'in_use' && $this->current_patient_id !== null;
    }

    /**
     * Update data IoT
     */
    public function updateIoTData(array $data): void
    {
        $this->iot_data = $data;
        $this->last_iot_update = now();
        $this->save();
    }

    /**
     * Attach ke pasien
     */
    public function attachToPatient(int $patientId): void
    {
        $this->current_patient_id = $patientId;
        $this->status = 'in_use';
        $this->attached_at = now();
        $this->save();
    }

    /**
     * Detach dari pasien
     */
    public function detachFromPatient(): void
    {
        $this->current_patient_id = null;
        $this->status = 'available';
        $this->detached_at = now();
        $this->save();
    }
}
