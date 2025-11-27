<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicalProcedure extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'procedure_code',
        'procedure_name',
        'procedure_description',
        'procedure_type',
        'procedure_date',
        'procedure_notes',
        'status',
        'doctor_signature',
        'signed_at',
        'signature_hash',
        'materials_used',
        'equipment_used',
        'requires_sterilization',
        'sterilization_record_id',
    ];

    protected $casts = [
        'procedure_date' => 'datetime',
        'signed_at' => 'datetime',
        'materials_used' => 'array',
        'equipment_used' => 'array',
        'requires_sterilization' => 'boolean',
    ];

    /**
     * Relasi ke pasien
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Relasi ke dokter
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'doctor_id');
    }

    /**
     * Relasi ke sterilization record
     */
    public function sterilizationRecord(): BelongsTo
    {
        return $this->belongsTo(SterilizationRecord::class);
    }

    /**
     * Verifikasi signature
     */
    public function verifySignature(): bool
    {
        if (!$this->signature_hash || !$this->doctor_signature) {
            return false;
        }
        return hash('sha256', $this->doctor_signature . $this->doctor_id . $this->procedure_date) === $this->signature_hash;
    }

    /**
     * Generate signature hash
     */
    public function generateSignatureHash(): string
    {
        return hash('sha256', $this->doctor_signature . $this->doctor_id . $this->procedure_date);
    }
}
