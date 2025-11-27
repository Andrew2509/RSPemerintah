<?php

namespace App\Services;

use App\Enums\RoomType;
use App\Models\Bed;
use App\Models\Patient;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HealthReportService
{
    public function mortalityReport(Carbon $from, Carbon $to): array
    {
        $patients = Patient::where('status', 'deceased')
            ->whereBetween('updated_at', [$from, $to])
            ->get();

        $daily = $patients->groupBy(fn ($patient) => $patient->updated_at->format('Y-m-d'))
            ->map(fn ($group, $day) => [
                'date' => Carbon::createFromFormat('Y-m-d', $day)->format('d M Y'),
                'count' => $group->count(),
            ])
            ->values()
            ->toArray();

        return [
            'total' => $patients->count(),
            'daily' => $daily,
        ];
    }

    public function borReport(): array
    {
        $totalBeds = Bed::count();
        $occupiedBeds = Bed::where('status', 'occupied')->count();

        $rooms = Room::with(['beds'])
            ->get()
            ->map(fn (Room $room) => [
                'room_name' => $room->room_name,
                'total' => $room->beds->count(),
                'occupied' => $room->beds->where('status', 'occupied')->count(),
                'bor' => $room->beds->count() === 0 ? 0 : round(($room->beds->where('status', 'occupied')->count() / $room->beds->count()) * 100, 2),
            ])
            ->filter(fn ($row) => $row['total'] > 0)
            ->toArray();

        return [
            'overall' => $totalBeds === 0 ? 0 : round(($occupiedBeds / $totalBeds) * 100, 2),
            'rooms' => $rooms,
        ];
    }

    public function icuReport(): array
    {
        $icuRooms = Room::where('room_type', RoomType::ICU)->with('beds')->get();

        $records = $icuRooms->map(fn (Room $room) => [
            'room_name' => $room->room_name,
            'total_beds' => $room->beds->count(),
            'occupied' => $room->beds->where('status', 'occupied')->count(),
            'occupancy_rate' => $room->beds->count() === 0 ? 0 : round(($room->beds->where('status', 'occupied')->count() / $room->beds->count()) * 100, 2),
        ])->toArray();

        return [
            'total_icu_rooms' => $icuRooms->count(),
            'records' => $records,
        ];
    }
}

