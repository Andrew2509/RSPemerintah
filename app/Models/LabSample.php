<?php

namespace App\Models;

use App\Enums\LabStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabSample extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'lab_order_id',
        'lab_test_id',
        'sample_barcode',
        'tube_type',
        'status',
        'collected_at',
        'sent_at',
        'received_at',
        'processed_at',
        'collection_notes',
        'rejection_reason',
        'collected_by',
    ];

    protected $casts = [
        'status' => LabStatus::class,
        'collected_at' => 'datetime',
        'sent_at' => 'datetime',
        'received_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    /**
     * Relasi ke lab order
     */
    public function labOrder(): BelongsTo
    {
        return $this->belongsTo(LabOrder::class);
    }

    /**
     * Relasi ke lab test
     */
    public function labTest(): BelongsTo
    {
        return $this->belongsTo(LabTest::class);
    }

    /**
     * Relasi ke staff yang mengambil sampel
     */
    public function collectedByStaff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'collected_by');
    }

    /**
     * Relasi ke lab results
     */
    public function labResults(): HasMany
    {
        return $this->hasMany(LabResult::class);
    }

    /**
     * Generate barcode untuk sampel
     */
    public static function generateBarcode(): string
    {
        return 'SMP-' . now()->format('Ymd') . '-' . strtoupper(uniqid());
    }

    /**
     * Update status sampel
     */
    public function updateStatus(LabStatus $status, ?string $notes = null): void
    {
        $this->status = $status;
        
        switch ($status) {
            case LabStatus::COLLECTED:
                $this->collected_at = now();
                break;
            case LabStatus::IN_TRANSIT:
                $this->sent_at = now();
                break;
            case LabStatus::RECEIVED:
                $this->received_at = now();
                break;
            case LabStatus::PROCESSING:
                $this->processed_at = now();
                break;
        }
        
        if ($notes) {
            $this->collection_notes = $notes;
        }
        
        $this->save();
    }
}
