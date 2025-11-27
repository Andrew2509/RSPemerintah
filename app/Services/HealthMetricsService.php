<?php

namespace App\Services;

use App\Enums\RoomType;
use App\Models\Bed;
use App\Models\Patient;
use App\Models\Room;
use App\Models\TriageRecord;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HealthMetricsService
{
    public function triageCount(Carbon $date = null): int
    {
        $date = $date ?? Carbon::today();

        return TriageRecord::whereDate('triage_time', $date->toDateString())->count();
    }

    public function triageTrend(int $days = 7): array
    {
        $startDate = Carbon::today()->subDays($days - 1);

        $trend = TriageRecord::whereDate('triage_time', '>=', $startDate)
            ->select(DB::raw('DATE(triage_time) as date'), DB::raw('COUNT(*) as total'))
            ->groupBy(DB::raw('DATE(triage_time)'))
            ->orderBy('date')
            ->get()
            ->keyBy(fn ($row) => $row->date);

        $result = [];

        for ($i = 0; $i < $days; $i++) {
            $day = $startDate->copy()->addDays($i);
            $formatted = $day->format('Y-m-d');

            $result[] = [
                'label' => $day->format('d M'),
                'count' => $trend[$formatted]->total ?? 0,
            ];
        }

        return $result;
    }

    public function mortalityCount(Carbon $from = null, Carbon $to = null): int
    {
        $from = $from ?? Carbon::now()->startOfMonth();
        $to = $to ?? Carbon::now()->endOfMonth();

        return Patient::where('status', 'deceased')
            ->whereBetween('updated_at', [$from, $to])
            ->count();
    }

    public function berthOccupancyRate(): float
    {
        $totalBeds = Bed::count();
        if ($totalBeds === 0) {
            return 0;
        }

        $occupiedBeds = Bed::where('status', 'occupied')->count();

        return round(($occupiedBeds / $totalBeds) * 100, 2);
    }

    public function icuOccupancyRate(): float
    {
        $icuRoomIds = Room::where('room_type', RoomType::ICU)->pluck('id');
        if ($icuRoomIds->isEmpty()) {
            return 0;
        }

        $icuBeds = Bed::whereIn('room_id', $icuRoomIds)->count();
        if ($icuBeds === 0) {
            return 0;
        }

        $occupiedIcu = Bed::whereIn('room_id', $icuRoomIds)
            ->where('status', 'occupied')
            ->count();

        return round(($occupiedIcu / $icuBeds) * 100, 2);
    }

    public function icuActivePatients(): int
    {
        $icuRoomIds = Room::where('room_type', RoomType::ICU)->pluck('id');
        if ($icuRoomIds->isEmpty()) {
            return 0;
        }

        return Bed::whereIn('room_id', $icuRoomIds)
            ->whereNotNull('current_patient_id')
            ->count();
    }

    public function totalPatientsOnService(): int
    {
        return Patient::where('status', 'active')->count();
    }

    public function valuesSummary(): array
    {
        return [
            'triage_today' => $this->triageCount(),
            'mortalitas_month' => $this->mortalityCount(),
            'bor_rate' => $this->berthOccupancyRate(),
            'icu_occupancy' => $this->icuOccupancyRate(),
            'icu_patients' => $this->icuActivePatients(),
            'active_patients' => $this->totalPatientsOnService(),
        ];
    }
}

