<?php

namespace App\Services;

use App\Enums\IsolationType;
use App\Models\Bed;
use App\Models\Patient;
use App\Models\Room;
use App\Models\RoomTransfer;
use App\Models\Staff;

class RoomManagementService
{
    /**
     * Transfer pasien antar ruangan dengan tracking risiko
     */
    public function transferPatient(
        Patient $patient,
        Room $toRoom,
        ?Bed $toBed = null,
        ?string $reason = null,
        ?Staff $transferredBy = null
    ): RoomTransfer {
        $fromRoom = $patient->currentRoom;
        $fromBed = $patient->currentBed;

        // Jika bed tidak ditentukan, ambil bed yang tersedia
        if (!$toBed) {
            $toBed = $toRoom->getAvailableBed();
            if (!$toBed) {
                throw new \Exception('Tidak ada tempat tidur tersedia di ruangan ini.');
            }
        }

        // Cek apakah bed tersedia
        if (!$toBed->isAvailable()) {
            throw new \Exception('Tempat tidur tidak tersedia.');
        }

        // Hitung risiko infeksi silang
        $riskLevel = $this->calculateRiskLevel($fromRoom, $toRoom);
        $requiresIsolation = $this->requiresIsolation($fromRoom, $toRoom);
        $isolationType = $this->determineIsolationType($fromRoom, $toRoom);

        // Buat record transfer
        $transfer = RoomTransfer::create([
            'patient_id' => $patient->id,
            'from_room_id' => $fromRoom?->id,
            'from_bed_id' => $fromBed?->id,
            'to_room_id' => $toRoom->id,
            'to_bed_id' => $toBed->id,
            'transfer_date' => now(),
            'transfer_reason' => $reason,
            'risk_level' => $riskLevel,
            'risk_notes' => $this->generateRiskNotes($fromRoom, $toRoom, $riskLevel),
            'requires_isolation' => $requiresIsolation,
            'isolation_type' => $requiresIsolation ? $isolationType : null,
            'transferred_by' => $transferredBy?->id,
        ]);

        // Vacate bed lama jika ada
        if ($fromBed) {
            $fromBed->vacate();
        }

        // Assign pasien ke bed baru
        $toBed->assignPatient($patient->id);

        // Update patient location
        $patient->current_room_id = $toRoom->id;
        $patient->current_bed_id = $toBed->id;
        $patient->admitted_at = now();
        $patient->save();

        return $transfer;
    }

    /**
     * Hitung tingkat risiko infeksi silang
     */
    public function calculateRiskLevel(?Room $fromRoom, Room $toRoom): string
    {
        if (!$fromRoom) {
            return 'low';
        }

        $fromIsolation = $fromRoom->isolation_type;
        $toIsolation = $toRoom->isolation_type;

        // Dari isolasi airborne ke non-isolasi = critical
        if ($fromIsolation === IsolationType::AIRBORNE && 
            ($toIsolation === IsolationType::NONE || !$toRoom->requiresIsolation())) {
            return 'critical';
        }

        // Dari isolasi droplet/contact ke non-isolasi = high
        if (in_array($fromIsolation, [IsolationType::DROPLET, IsolationType::CONTACT]) &&
            ($toIsolation === IsolationType::NONE && !$toRoom->requiresIsolation())) {
            return 'high';
        }

        // Dari isolasi ke isolasi berbeda = medium
        if ($fromIsolation !== IsolationType::NONE && $toIsolation !== IsolationType::NONE &&
            $fromIsolation !== $toIsolation) {
            return 'medium';
        }

        // Dari isolasi ke isolasi sama = low
        if ($fromIsolation === $toIsolation && $fromIsolation !== IsolationType::NONE) {
            return 'low';
        }

        return 'low';
    }

    /**
     * Cek apakah memerlukan isolasi
     */
    public function requiresIsolation(?Room $fromRoom, Room $toRoom): bool
    {
        if ($toRoom->room_type->requiresIsolation()) {
            return true;
        }

        // Jika dari ruangan isolasi, tetap perlu isolasi
        if ($fromRoom && $fromRoom->isolation_type !== IsolationType::NONE) {
            return true;
        }

        return false;
    }

    /**
     * Tentukan jenis isolasi yang diperlukan
     */
    public function determineIsolationType(?Room $fromRoom, Room $toRoom): ?IsolationType
    {
        // Jika ruangan tujuan sudah punya isolasi type, gunakan itu
        if ($toRoom->isolation_type !== IsolationType::NONE) {
            return $toRoom->isolation_type;
        }

        // Jika dari ruangan isolasi, bawa isolasi type-nya
        if ($fromRoom && $fromRoom->isolation_type !== IsolationType::NONE) {
            return $fromRoom->isolation_type;
        }

        return null;
    }

    /**
     * Generate catatan risiko
     */
    public function generateRiskNotes(?Room $fromRoom, Room $toRoom, string $riskLevel): string
    {
        $notes = [];

        if ($fromRoom) {
            $notes[] = "Dari: {$fromRoom->room_name} ({$fromRoom->isolation_type->label()})";
        }
        $notes[] = "Ke: {$toRoom->room_name} ({$toRoom->isolation_type->label()})";
        $notes[] = "Tingkat Risiko: " . strtoupper($riskLevel);

        if ($riskLevel === 'critical' || $riskLevel === 'high') {
            $notes[] = "PERHATIAN: Perlu protokol isolasi ketat dan pembersihan ruangan setelah transfer.";
        }

        return implode("\n", $notes);
    }

    /**
     * Get ketersediaan tempat tidur real-time
     */
    public function getBedAvailability(Room $room): array
    {
        $beds = $room->beds;
        $total = $beds->count();
        $available = $beds->where('status', 'available')->count();
        $occupied = $beds->where('status', 'occupied')->count();
        $maintenance = $beds->where('status', 'maintenance')->count();
        $reserved = $beds->where('status', 'reserved')->count();

        return [
            'total' => $total,
            'available' => $available,
            'occupied' => $occupied,
            'maintenance' => $maintenance,
            'reserved' => $reserved,
            'occupancy_rate' => $total > 0 ? round(($occupied / $total) * 100, 2) : 0,
        ];
    }

    /**
     * Get semua ruangan dengan ketersediaan
     */
    public function getAllRoomsAvailability(): array
    {
        $rooms = Room::with('beds')->where('status', 'active')->get();
        $result = [];

        foreach ($rooms as $room) {
            $result[] = [
                'room' => $room,
                'availability' => $this->getBedAvailability($room),
            ];
        }

        return $result;
    }
}
