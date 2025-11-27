<?php

namespace App\Livewire;

use App\Enums\Department;
use App\Enums\ShiftType;
use App\Models\ShiftSchedule;
use App\Models\Staff;
use App\Services\ShiftSchedulingService;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class ShiftManagement extends Component
{
    use WithPagination;

    public $showModal = false;
    public $editingId = null;
    public $selectedDate = '';
    public $selectedDepartment = '';
    public $selectedShiftType = '';

    // Form fields
    public $staff_id = '';
    public $shift_date = '';
    public $shift_type = '';
    public $department = '';
    public $start_time = '';
    public $end_time = '';
    public $is_rotated = false;
    public $notes = '';
    public $is_active = true;

    protected $queryString = [
        'selectedDate' => ['except' => ''],
        'selectedDepartment' => ['except' => ''],
        'selectedShiftType' => ['except' => ''],
    ];

    protected $rules = [
        'staff_id' => 'required|exists:staff,id',
        'shift_date' => 'required|date',
        'shift_type' => 'required|in:morning,afternoon,night',
        'department' => 'required|in:icu,isolation,surgery,er,ward,outpatient',
        'start_time' => 'required',
        'end_time' => 'required',
        'is_rotated' => 'boolean',
        'notes' => 'nullable|string',
        'is_active' => 'boolean',
    ];

    public function mount()
    {
        $this->selectedDate = now()->format('Y-m-d');
        $this->resetForm();
    }

    public function updatingSelectedDate()
    {
        $this->resetPage();
    }

    public function updatingSelectedDepartment()
    {
        $this->resetPage();
    }

    public function updatingSelectedShiftType()
    {
        $this->resetPage();
    }

    public function openModal($id = null)
    {
        $this->editingId = $id;
        if ($id) {
            $shift = ShiftSchedule::findOrFail($id);
            $this->staff_id = $shift->staff_id;
            $this->shift_date = $shift->shift_date->format('Y-m-d');
            $this->shift_type = $shift->shift_type->value;
            $this->department = $shift->department->value;
            $this->start_time = $shift->start_time->format('H:i');
            $this->end_time = $shift->end_time->format('H:i');
            $this->is_rotated = $shift->is_rotated;
            $this->notes = $shift->notes;
            $this->is_active = $shift->is_active;
        } else {
            $this->resetForm();
            if ($this->selectedDate) {
                $this->shift_date = $this->selectedDate;
            }
            if ($this->selectedDepartment) {
                $this->department = $this->selectedDepartment;
            }
            if ($this->selectedShiftType) {
                $this->shift_type = $this->selectedShiftType;
            }
        }
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->editingId = null;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->staff_id = '';
        $this->shift_date = '';
        $this->shift_type = '';
        $this->department = '';
        $this->start_time = '';
        $this->end_time = '';
        $this->is_rotated = false;
        $this->notes = '';
        $this->is_active = true;
    }

    public function updatedShiftType()
    {
        if ($this->shift_type) {
            $shiftType = ShiftType::from($this->shift_type);
            $this->start_time = $shiftType->startTime();
            $this->end_time = $shiftType->endTime();
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'staff_id' => $this->staff_id,
            'shift_date' => $this->shift_date,
            'shift_type' => $this->shift_type,
            'department' => $this->department,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'is_rotated' => $this->is_rotated,
            'notes' => $this->notes ?: null,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId) {
            $shift = ShiftSchedule::findOrFail($this->editingId);
            $shift->update($data);
            session()->flash('message', 'Jadwal shift berhasil diperbarui.');
        } else {
            ShiftSchedule::create($data);
            session()->flash('message', 'Jadwal shift berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        $shift = ShiftSchedule::findOrFail($id);
        $shift->delete();
        session()->flash('message', 'Jadwal shift berhasil dihapus.');
    }

    public function generateAutoSchedule()
    {
        if (!$this->selectedDepartment) {
            session()->flash('error', 'Pilih departemen terlebih dahulu.');
            return;
        }

        $startDate = $this->selectedDate ? Carbon::parse($this->selectedDate) : now();
        $endDate = $startDate->copy()->addDays(7);
        $department = Department::from($this->selectedDepartment);

        $service = new ShiftSchedulingService();
        $schedules = $service->generateShiftSchedule($startDate, $endDate, $department);

        session()->flash('message', 'Jadwal shift otomatis berhasil dibuat untuk 7 hari ke depan.');
        $this->resetPage();
    }

    public function render()
    {
        $query = ShiftSchedule::with('staff');

        if ($this->selectedDate) {
            $query->whereDate('shift_date', $this->selectedDate);
        }

        if ($this->selectedDepartment) {
            $query->where('department', $this->selectedDepartment);
        }

        if ($this->selectedShiftType) {
            $query->where('shift_type', $this->selectedShiftType);
        }

        $shifts = $query->orderBy('shift_date')->orderBy('start_time')->paginate(15);

        // Get available staff for dropdown
        $availableStaff = Staff::active()
            ->orderBy('name')
            ->get();

        return view('livewire.shift-management', [
            'shifts' => $shifts,
            'availableStaff' => $availableStaff,
            'shiftTypes' => ShiftType::cases(),
            'departments' => Department::cases(),
        ]);
    }
}
