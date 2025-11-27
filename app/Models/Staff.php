<?php

namespace App\Models;

use App\Enums\StaffLevel;
use App\Enums\StaffType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_number',
        'name',
        'type',
        'level',
        'specialization',
        'sub_specialization',
        'license_number',
        'license_issued_at',
        'license_expires_at',
        'license_file',
        'departments',
        'is_on_call',
        'phone',
        'email',
        'address',
        'is_active',
    ];

    protected $casts = [
        'type' => StaffType::class,
        'level' => StaffLevel::class,
        'departments' => 'array',
        'is_on_call' => 'boolean',
        'is_active' => 'boolean',
        'license_issued_at' => 'date',
        'license_expires_at' => 'date',
    ];

    /**
     * Relasi ke shift schedules
     */
    public function shiftSchedules(): HasMany
    {
        return $this->hasMany(ShiftSchedule::class);
    }

    /**
     * Relasi ke medical procedures sebagai dokter
     */
    public function medicalProcedures(): HasMany
    {
        return $this->hasMany(MedicalProcedure::class, 'doctor_id');
    }

    /**
     * Cek apakah license masih valid
     */
    public function isLicenseValid(): bool
    {
        if (!$this->license_expires_at) {
            return false;
        }
        return $this->license_expires_at->isFuture();
    }

    /**
     * Cek apakah staff bisa ditugaskan ke departemen tertentu
     */
    public function canBeAssignedTo(string $department): bool
    {
        if (!$this->departments) {
            return false;
        }
        return in_array($department, $this->departments);
    }

    /**
     * Scope untuk dokter
     */
    public function scopeDoctors($query)
    {
        return $query->where('type', StaffType::DOCTOR->value);
    }

    /**
     * Scope untuk perawat
     */
    public function scopeNurses($query)
    {
        return $query->where('type', StaffType::NURSE->value);
    }

    /**
     * Scope untuk aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
