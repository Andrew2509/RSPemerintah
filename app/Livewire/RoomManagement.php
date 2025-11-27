<?php

namespace App\Livewire;

use App\Enums\IsolationType;
use App\Enums\RoomType;
use App\Models\Bed;
use App\Models\Room;
use App\Services\RoomManagementService;
use Livewire\Component;
use Livewire\WithPagination;

class RoomManagement extends Component
{
    use WithPagination;

    public $showModal = false;
    public $showBedModal = false;
    public $editingId = null;
    public $editingBedId = null;
    public $selectedRoomId = null;
    public $search = '';
    public $roomTypeFilter = '';
    public $statusFilter = '';

    // Room form fields
    public $room_number = '';
    public $room_name = '';
    public $room_type = '';
    public $isolation_type = 'none';
    public $has_negative_pressure = false;
    public $has_positive_pressure = false;
    public $total_beds = 0;
    public $daily_rate = 0;
    public $status = 'active';
    public $notes = '';

    // Bed form fields
    public $bed_number = '';
    public $bed_status = 'available';
    public $bed_notes = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'roomTypeFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    protected $rules = [
        'room_number' => 'required|string|unique:rooms,room_number',
        'room_name' => 'required|string|max:255',
        'room_type' => 'required|in:isolation,icu,nicu,hd,surgery_elective,surgery_emergency,ward,outpatient',
        'isolation_type' => 'required|in:airborne,droplet,contact,none',
        'has_negative_pressure' => 'boolean',
        'has_positive_pressure' => 'boolean',
        'total_beds' => 'required|integer|min:0',
        'daily_rate' => 'required|numeric|min:0',
        'status' => 'required|in:active,maintenance,closed',
        'notes' => 'nullable|string',
    ];

    protected $bedRules = [
        'bed_number' => 'required|string',
        'bed_status' => 'required|in:available,occupied,maintenance,reserved',
        'bed_notes' => 'nullable|string',
    ];

    public function mount()
    {
        $this->resetForm();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRoomTypeFilter()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function openModal($id = null)
    {
        $this->editingId = $id;
        if ($id) {
            $room = Room::findOrFail($id);
            $this->room_number = $room->room_number;
            $this->room_name = $room->room_name;
            $this->room_type = $room->room_type->value;
            $this->isolation_type = $room->isolation_type->value;
            $this->has_negative_pressure = $room->has_negative_pressure;
            $this->has_positive_pressure = $room->has_positive_pressure;
            $this->total_beds = $room->total_beds;
            $this->daily_rate = $room->daily_rate;
            $this->status = $room->status;
            $this->notes = $room->notes;
        } else {
            $this->resetForm();
        }
        $this->showModal = true;
    }

    public function openBedModal($roomId, $bedId = null)
    {
        $this->selectedRoomId = $roomId;
        $this->editingBedId = $bedId;
        if ($bedId) {
            $bed = Bed::findOrFail($bedId);
            $this->bed_number = $bed->bed_number;
            $this->bed_status = $bed->status;
            $this->bed_notes = $bed->notes;
        } else {
            $this->resetBedForm();
        }
        $this->showBedModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->editingId = null;
        $this->resetForm();
    }

    public function closeBedModal()
    {
        $this->showBedModal = false;
        $this->editingBedId = null;
        $this->selectedRoomId = null;
        $this->resetBedForm();
    }

    public function resetForm()
    {
        $this->room_number = '';
        $this->room_name = '';
        $this->room_type = '';
        $this->isolation_type = 'none';
        $this->has_negative_pressure = false;
        $this->has_positive_pressure = false;
        $this->total_beds = 0;
        $this->daily_rate = 0;
        $this->status = 'active';
        $this->notes = '';
    }

    public function resetBedForm()
    {
        $this->bed_number = '';
        $this->bed_status = 'available';
        $this->bed_notes = '';
    }

    public function save()
    {
        $rules = $this->rules;
        if ($this->editingId) {
            $rules['room_number'] = 'required|string|unique:rooms,room_number,' . $this->editingId;
        }

        $this->validate($rules);

        $data = [
            'room_number' => $this->room_number,
            'room_name' => $this->room_name,
            'room_type' => $this->room_type,
            'isolation_type' => $this->isolation_type,
            'has_negative_pressure' => $this->has_negative_pressure,
            'has_positive_pressure' => $this->has_positive_pressure,
            'total_beds' => $this->total_beds,
            'daily_rate' => $this->daily_rate,
            'status' => $this->status,
            'notes' => $this->notes ?: null,
        ];

        if ($this->editingId) {
            $room = Room::findOrFail($this->editingId);
            $room->update($data);
            session()->flash('message', 'Ruangan berhasil diperbarui.');
        } else {
            $room = Room::create($data);
            session()->flash('message', 'Ruangan berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function saveBed()
    {
        $rules = $this->bedRules;
        if ($this->editingBedId) {
            $rules['bed_number'] = 'required|string|unique:beds,bed_number,' . $this->editingBedId . ',id,room_id,' . $this->selectedRoomId;
        } else {
            $rules['bed_number'] = 'required|string|unique:beds,bed_number,NULL,id,room_id,' . $this->selectedRoomId;
        }

        $this->validate($rules, [], [
            'bed_number' => 'nomor tempat tidur',
            'bed_status' => 'status',
            'bed_notes' => 'catatan',
        ]);

        $data = [
            'room_id' => $this->selectedRoomId,
            'bed_number' => $this->bed_number,
            'status' => $this->bed_status,
            'notes' => $this->bed_notes ?: null,
        ];

        if ($this->editingBedId) {
            $bed = Bed::findOrFail($this->editingBedId);
            $bed->update($data);
            session()->flash('message', 'Tempat tidur berhasil diperbarui.');
        } else {
            Bed::create($data);
            $room = Room::find($this->selectedRoomId);
            $room->updateAvailableBeds();
            session()->flash('message', 'Tempat tidur berhasil ditambahkan.');
        }

        $this->closeBedModal();
    }

    public function delete($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();
        session()->flash('message', 'Ruangan berhasil dihapus.');
    }

    public function deleteBed($id)
    {
        $bed = Bed::findOrFail($id);
        $room = $bed->room;
        $bed->delete();
        $room->updateAvailableBeds();
        session()->flash('message', 'Tempat tidur berhasil dihapus.');
    }

    public function render()
    {
        $query = Room::with('beds');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('room_number', 'like', '%' . $this->search . '%')
                  ->orWhere('room_name', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->roomTypeFilter) {
            $query->where('room_type', $this->roomTypeFilter);
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $rooms = $query->orderBy('room_number')->paginate(10);

        // Get availability for each room
        $service = new RoomManagementService();
        $roomsWithAvailability = [];
        foreach ($rooms as $room) {
            $roomsWithAvailability[] = [
                'room' => $room,
                'availability' => $service->getBedAvailability($room),
            ];
        }

        return view('livewire.room-management', [
            'rooms' => $rooms,
            'roomsWithAvailability' => $roomsWithAvailability,
            'roomTypes' => RoomType::cases(),
            'isolationTypes' => IsolationType::cases(),
        ]);
    }
}
