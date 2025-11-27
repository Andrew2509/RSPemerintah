<?php

namespace App\Models;

use App\Enums\Department;
use App\Enums\ShiftType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShiftSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'shift_date',
        'shift_type',
        'department',
        'start_time',
        'end_time',
        'is_rotated',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'shift_type' => ShiftType::class,
        'department' => Department::class,
        'shift_date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_rotated' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke staff
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Scope untuk shift aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk tanggal tertentu
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('shift_date', $date);
    }

    /**
     * Scope untuk departemen tertentu
     */
    public function scopeForDepartment($query, $department)
    {
        return $query->where('department', $department);
    }
}
