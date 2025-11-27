<?php

namespace App\Livewire;

use App\Models\Bed;
use App\Models\Patient;
use App\Models\Room;
use App\Services\RoomManagementService;
use Livewire\Component;

class PatientRoomTransfer extends Component
{
    public $patientId;
    public $patient;
    public $showModal = false;

    // Form fields
    public $to_room_id = '';
    public $to_bed_id = '';
    public $transfer_reason = '';
    public $risk_notes = '';

    // Calculated fields
    public $calculatedRiskLevel = 'low';
    public $requiresIsolation = false;
    public $isolationType = null;

    protected $rules = [
        'to_room_id' => 'required|exists:rooms,id',
        'to_bed_id' => 'required|exists:beds,id',
        'transfer_reason' => 'nullable|string',
    ];

    public function mount($id)
    {
        $this->patientId = $id;
        $this->patient = Patient::with(['currentRoom', 'currentBed'])->findOrFail($id);
    }

    public function openModal()
    {
        $this->showModal = true;
        $this->resetTransferForm();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetTransferForm();
    }

    public function resetTransferForm()
    {
        $this->to_room_id = '';
        $this->to_bed_id = '';
        $this->transfer_reason = '';
        $this->risk_notes = '';
        $this->calculatedRiskLevel = 'low';
        $this->requiresIsolation = false;
        $this->isolationType = null;
    }

    public function updatedToRoomId()
    {
        $this->to_bed_id = '';
        $this->calculateRisk();
    }

    public function calculateRisk()
    {
        if (!$this->to_room_id) {
            return;
        }

        $service = new RoomManagementService();
        $fromRoom = $this->patient->currentRoom;
        $toRoom = Room::find($this->to_room_id);

        if (!$toRoom) {
            return;
        }

        // Calculate risk using service
        $service = new RoomManagementService();
        $this->calculatedRiskLevel = $service->calculateRiskLevel($fromRoom, $toRoom);
        $this->requiresIsolation = $service->requiresIsolation($fromRoom, $toRoom);
        $isolationType = $service->determineIsolationType($fromRoom, $toRoom);
        $this->isolationType = $isolationType?->value;
        $this->risk_notes = $service->generateRiskNotes($fromRoom, $toRoom, $this->calculatedRiskLevel);
    }

    public function transfer()
    {
        $this->validate();

        try {
            $service = new RoomManagementService();
            $toRoom = Room::findOrFail($this->to_room_id);
            $toBed = Bed::findOrFail($this->to_bed_id);

            $transfer = $service->transferPatient(
                $this->patient,
                $toRoom,
                $toBed,
                $this->transfer_reason,
                auth()->user() ? auth()->user() : null
            );

            session()->flash('message', 'Pasien berhasil dipindahkan ke ruangan baru.');
            session()->flash('message_type', 'success');
            $this->closeModal();
            $this->patient->refresh();

            return $this->redirect(route('patients.show', $this->patientId), navigate: true);
        } catch (\Exception $e) {
            session()->flash('message', 'Error: ' . $e->getMessage());
            session()->flash('message_type', 'error');
        }
    }

    public function render()
    {
        $availableRooms = Room::where('status', 'active')
            ->with(['beds' => function($query) {
                $query->where('status', 'available');
            }])
            ->get();

        $availableBeds = [];
        if ($this->to_room_id) {
            $availableBeds = Bed::where('room_id', $this->to_room_id)
                ->where('status', 'available')
                ->get();
        }

        return view('livewire.patient-room-transfer', [
            'availableRooms' => $availableRooms,
            'availableBeds' => $availableBeds,
        ]);
    }
}
