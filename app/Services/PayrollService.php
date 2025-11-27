<?php

namespace App\Services;

use App\Models\PayrollEntry;
use App\Models\ShiftSchedule;
use App\Models\Staff;
use Carbon\Carbon;

class PayrollService
{
    public function calculateForPeriod(Staff $staff, Carbon $period): PayrollEntry
    {
        $periodKey = $period->format('Y-m');

        $attendanceDays = ShiftSchedule::where('staff_id', $staff->id)
            ->whereYear('shift_date', $period->year)
            ->whereMonth('shift_date', $period->month)
            ->distinct('shift_date')
            ->count('shift_date');

        $directActions = $staff->medicalProcedures()
            ->whereYear('procedure_date', $period->year)
            ->whereMonth('procedure_date', $period->month)
            ->where('status', 'completed')
            ->count();

        $assistActions = 0; // placeholder for future data, currently zero

        $departmentShifts = ShiftSchedule::where('staff_id', $staff->id)
            ->whereYear('shift_date', $period->year)
            ->whereMonth('shift_date', $period->month)
            ->whereIn('department', ['icu', 'er', 'isolation'])
            ->count();

        $bpjsClaims = PayrollEntry::where('staff_id', $staff->id)
            ->where('period', $periodKey)
            ->value('bpjs_claims');
        $bpjsClaims = $bpjsClaims ?? 0;

        $rates = config('payroll.rates');

        $attendanceAmount = $attendanceDays * ($rates['attendance'] ?? 0);
        $directAmount = $directActions * ($rates['direct_action'] ?? 0);
        $assistAmount = $assistActions * ($rates['assist_action'] ?? 0);
        $departmentRate = ($rates['department_bonus']['icu'] ?? 0);
        $departmentBonus = $departmentShifts * $departmentRate;
        $bpjsBonus = $bpjsClaims * ($rates['bpjs_claim'] ?? 0);

        $total = $attendanceAmount + $directAmount + $assistAmount + $departmentBonus + $bpjsBonus;

        return PayrollEntry::updateOrCreate([
            'staff_id' => $staff->id,
            'period' => $periodKey,
        ], [
            'attendance_days' => $attendanceDays,
            'direct_actions' => $directActions,
            'assist_actions' => $assistActions,
            'department_shifts' => $departmentShifts,
            'bpjs_claims' => $bpjsClaims,
            'attendance_amount' => $attendanceAmount,
            'direct_amount' => $directAmount,
            'assist_amount' => $assistAmount,
            'department_bonus' => $departmentBonus,
            'bpjs_bonus' => $bpjsBonus,
            'total_compensation' => $total,
        ]);
    }

    public function summaryForPeriod(Carbon $period): array
    {
        $periodKey = $period->format('Y-m');

        $entries = PayrollEntry::with('staff')
            ->where('period', $periodKey)
            ->get();

        return [
            'entries' => $entries,
            'total_payout' => $entries->sum('total_compensation'),
        ];
    }
}

