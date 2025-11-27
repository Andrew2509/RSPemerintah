<?php

namespace App\Livewire;

use App\Enums\Department;
use App\Enums\StaffLevel;
use App\Enums\StaffType;
use App\Models\Staff;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class StaffManagement extends Component
{
    use WithPagination, WithFileUploads;

    public $showModal = false;
    public $editingId = null;
    public $search = '';
    public $typeFilter = '';
    public $statusFilter = '';

    // Form fields
    public $employee_number = '';
    public $name = '';
    public $type = '';
    public $level = '';
    public $specialization = '';
    public $sub_specialization = '';
    public $license_number = '';
    public $license_issued_at = '';
    public $license_expires_at = '';
    public $license_file = null;
    public $departments = [];
    public $is_on_call = false;
    public $phone = '';
    public $email = '';
    public $address = '';
    public $is_active = true;

    protected $queryString = [
        'search' => ['except' => ''],
        'typeFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    protected function rules()
    {
        $rules = [
            'employee_number' => 'required|string|unique:staff,employee_number',
        'name' => 'required|string|max:255',
        'type' => 'required|in:doctor,nurse',
        'level' => 'nullable|in:senior,middle,junior',
        'specialization' => 'nullable|string|max:255',
        'sub_specialization' => 'nullable|string|max:255',
        'license_number' => 'nullable|string|max:255',
        'license_issued_at' => 'nullable|date',
        'license_expires_at' => 'nullable|date|after:license_issued_at',
        'license_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'departments' => 'nullable|array',
        'departments.*' => 'in:icu,isolation,surgery,er,ward,outpatient',
        'is_on_call' => 'boolean',
        'phone' => 'nullable|string|max:20',
        'email' => 'nullable|email|max:255',
        'address' => 'nullable|string',
            'is_active' => 'boolean',
        ];

        if ($this->editingId) {
            $rules['employee_number'] = 'required|string|unique:staff,employee_number,' . $this->editingId;
        }

        return $rules;
    }

    public function mount()
    {
        $this->resetForm();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingTypeFilter()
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
            $staff = Staff::findOrFail($id);
            $this->employee_number = $staff->employee_number;
            $this->name = $staff->name;
            $this->type = $staff->type->value;
            $this->level = $staff->level?->value;
            $this->specialization = $staff->specialization;
            $this->sub_specialization = $staff->sub_specialization;
            $this->license_number = $staff->license_number;
            $this->license_issued_at = $staff->license_issued_at?->format('Y-m-d');
            $this->license_expires_at = $staff->license_expires_at?->format('Y-m-d');
            $this->departments = $staff->departments ?? [];
            $this->is_on_call = $staff->is_on_call;
            $this->phone = $staff->phone;
            $this->email = $staff->email;
            $this->address = $staff->address;
            $this->is_active = $staff->is_active;
        } else {
            $this->resetForm();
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
        $this->employee_number = '';
        $this->name = '';
        $this->type = '';
        $this->level = '';
        $this->specialization = '';
        $this->sub_specialization = '';
        $this->license_number = '';
        $this->license_issued_at = '';
        $this->license_expires_at = '';
        $this->license_file = null;
        $this->departments = [];
        $this->is_on_call = false;
        $this->phone = '';
        $this->email = '';
        $this->address = '';
        $this->is_active = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'employee_number' => $this->employee_number,
            'name' => $this->name,
            'type' => $this->type,
            'level' => $this->level ?: null,
            'specialization' => $this->specialization ?: null,
            'sub_specialization' => $this->sub_specialization ?: null,
            'license_number' => $this->license_number ?: null,
            'license_issued_at' => $this->license_issued_at ?: null,
            'license_expires_at' => $this->license_expires_at ?: null,
            'departments' => $this->departments,
            'is_on_call' => $this->is_on_call,
            'phone' => $this->phone ?: null,
            'email' => $this->email ?: null,
            'address' => $this->address ?: null,
            'is_active' => $this->is_active,
        ];

        if ($this->license_file) {
            $data['license_file'] = $this->license_file->store('licenses', 'public');
        }

        if ($this->editingId) {
            $staff = Staff::findOrFail($this->editingId);
            $staff->update($data);
            session()->flash('message', 'Staff berhasil diperbarui.');
        } else {
            Staff::create($data);
            session()->flash('message', 'Staff berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function delete($id)
    {
        $staff = Staff::findOrFail($id);
        $staff->delete();
        session()->flash('message', 'Staff berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        $staff = Staff::findOrFail($id);
        $staff->is_active = !$staff->is_active;
        $staff->save();
        session()->flash('message', 'Status staff berhasil diubah.');
    }

    public function render()
    {
        $query = Staff::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('employee_number', 'like', '%' . $this->search . '%')
                  ->orWhere('license_number', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->typeFilter) {
            $query->where('type', $this->typeFilter);
        }

        if ($this->statusFilter !== '') {
            $query->where('is_active', $this->statusFilter === 'active');
        }

        $staffs = $query->orderBy('name')->paginate(10);

        return view('livewire.staff-management', [
            'staffs' => $staffs,
            'staffTypes' => StaffType::cases(),
            'staffLevels' => StaffLevel::cases(),
            'departmentOptions' => Department::cases(),
        ]);
    }
}
