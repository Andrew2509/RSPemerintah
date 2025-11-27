<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollEntry extends Model
{
    protected $fillable = [
        'staff_id',
        'period',
        'attendance_days',
        'direct_actions',
        'assist_actions',
        'department_shifts',
        'bpjs_claims',
        'attendance_amount',
        'direct_amount',
        'assist_amount',
        'department_bonus',
        'bpjs_bonus',
        'total_compensation',
        'notes',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
