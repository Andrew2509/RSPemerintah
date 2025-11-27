<?php

namespace App\Services;

use App\Enums\Department;
use App\Enums\ShiftType;
use App\Models\ShiftSchedule;
use App\Models\Staff;
use Carbon\Carbon;

class ShiftSchedulingService
{
    /**
     * Generate jadwal shift otomatis untuk periode tertentu
     */
    public function generateShiftSchedule(Carbon $startDate, Carbon $endDate, Department $department): array
    {
        $schedules = [];
        $currentDate = $startDate->copy();

        while ($currentDate->lte($endDate)) {
            foreach (ShiftType::cases() as $shiftType) {
                $staff = $this->findAvailableStaffForShift($currentDate, $shiftType, $department);
                
                if ($staff) {
                    $schedule = ShiftSchedule::create([
                        'staff_id' => $staff->id,
                        'shift_date' => $currentDate,
                        'shift_type' => $shiftType,
                        'department' => $department,
                        'start_time' => $shiftType->startTime(),
                        'end_time' => $shiftType->endTime(),
                        'is_rotated' => true,
                        'is_active' => true,
                    ]);
                    
                    $schedules[] = $schedule;
                }
            }
            
            $currentDate->addDay();
        }

        return $schedules;
    }

    /**
     * Cari staff yang tersedia untuk shift tertentu
     */
    protected function findAvailableStaffForShift(Carbon $date, ShiftType $shiftType, Department $department): ?Staff
    {
        // Cek apakah staff sudah ada jadwal di tanggal dan shift yang sama
        $busyStaffIds = ShiftSchedule::whereDate('shift_date', $date)
            ->where('shift_type', $shiftType)
            ->where('is_active', true)
            ->pluck('staff_id')
            ->toArray();

        // Cari staff yang:
        // 1. Aktif
        // 2. Bisa ditugaskan ke departemen tersebut
        // 3. Belum ada jadwal di shift tersebut
        // 4. License masih valid
        return Staff::active()
            ->where('is_active', true)
            ->where('license_expires_at', '>', now())
            ->where(function($query) use ($department) {
                $query->whereJsonContains('departments', $department->value)
                      ->orWhereNull('departments');
            })
            ->whereNotIn('id', $busyStaffIds)
            ->inRandomOrder()
            ->first();
    }

    /**
     * Rotasi shift untuk staff (pola rotasi ICU, isolasi, bedah, IGD)
     */
    public function rotateShifts(Department $department, int $rotationDays = 7): void
    {
        $startDate = now();
        $endDate = now()->addDays($rotationDays);

        $this->generateShiftSchedule($startDate, $endDate, $department);
    }

    /**
     * Get staff yang sedang jaga di shift saat ini
     */
    public function getCurrentShiftStaff(Department $department): array
    {
        $currentTime = now()->format('H:i');
        $currentDate = now()->toDateString();
        
        // Tentukan shift type berdasarkan waktu
        $shiftType = $this->getCurrentShiftType($currentTime);

        return ShiftSchedule::with('staff')
            ->whereDate('shift_date', $currentDate)
            ->where('shift_type', $shiftType)
            ->where('department', $department)
            ->where('is_active', true)
            ->get()
            ->pluck('staff')
            ->toArray();
    }

    /**
     * Tentukan shift type berdasarkan waktu
     */
    protected function getCurrentShiftType(string $time): ShiftType
    {
        $hour = (int) explode(':', $time)[0];
        
        if ($hour >= 7 && $hour < 15) {
            return ShiftType::MORNING;
        } elseif ($hour >= 15 && $hour < 23) {
            return ShiftType::AFTERNOON;
        } else {
            return ShiftType::NIGHT;
        }
    }
}
