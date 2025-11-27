<?php

namespace App\Livewire;

use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Patient;
use App\Models\Drug;
use App\Models\Staff;
use App\Enums\PrescriptionStatus;
use Livewire\Component;
use Livewire\WithPagination;

class PrescriptionManagement extends Component
{
    use WithPagination;

    public $showModal = false;
    public $showValidationModal = false;
    public $editingId = null;
    public $selectedPrescription = null;

    // Form fields
    public $patient_id = '';
    public $doctor_id = '';
    public $prescription_date;
    public $diagnosis = '';
    public $notes = '';
    public $items = [];

    // Filters
    public $search = '';
    public $statusFilter = '';
    public $patientFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'patientFilter' => ['except' => ''],
    ];

    public function mount()
    {
        $this->prescription_date = date('Y-m-d');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->editingId = null;
        $this->patient_id = '';
        $this->doctor_id = '';
        $this->prescription_date = date('Y-m-d');
        $this->diagnosis = '';
        $this->notes = '';
        $this->items = [];
    }

    public function addItem()
    {
        $this->items[] = [
            'drug_id' => '',
            'quantity' => 1,
            'unit' => 'tablet',
            'dosage' => '',
            'instructions' => '',
        ];
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function save()
    {
        $this->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:staff,id',
            'prescription_date' => 'required|date',
            'diagnosis' => 'nullable|string',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.drug_id' => 'required|exists:drugs,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit' => 'required|string',
            'items.*.dosage' => 'nullable|string',
            'items.*.instructions' => 'nullable|string',
        ], [
            'patient_id.required' => 'Pasien harus dipilih',
            'doctor_id.required' => 'Dokter harus dipilih',
            'prescription_date.required' => 'Tanggal resep harus diisi',
            'items.required' => 'Minimal harus ada 1 item obat',
            'items.*.drug_id.required' => 'Obat harus dipilih',
            'items.*.quantity.required' => 'Jumlah harus diisi',
        ]);

        try {
            $prescription = Prescription::create([
                'patient_id' => $this->patient_id,
                'doctor_id' => $this->doctor_id,
                'prescription_date' => $this->prescription_date,
                'diagnosis' => $this->diagnosis,
                'notes' => $this->notes,
                'status' => PrescriptionStatus::DRAFT,
            ]);

            foreach ($this->items as $itemData) {
                PrescriptionItem::create([
                    'prescription_id' => $prescription->id,
                    'drug_id' => $itemData['drug_id'],
                    'quantity' => $itemData['quantity'],
                    'unit' => $itemData['unit'],
                    'dosage' => $itemData['dosage'] ?? null,
                    'instructions' => $itemData['instructions'] ?? null,
                ]);
            }

            session()->flash('message', 'Resep berhasil dibuat.');
            $this->closeModal();
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menyimpan resep: ' . $e->getMessage());
        }
    }

    public function submitForValidation($prescriptionId)
    {
        try {
            $prescription = Prescription::findOrFail($prescriptionId);
            $prescription->status = PrescriptionStatus::PENDING;
            $prescription->save();

            session()->flash('message', 'Resep telah dikirim untuk validasi.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal mengirim resep: ' . $e->getMessage());
        }
    }

    public function openValidationModal($prescriptionId)
    {
        $this->selectedPrescription = Prescription::with(['patient', 'doctor', 'items.drug'])->findOrFail($prescriptionId);
        $this->showValidationModal = true;
    }

    public function closeValidationModal()
    {
        $this->showValidationModal = false;
        $this->selectedPrescription = null;
    }

    public function render()
    {
        $query = Prescription::with(['patient', 'doctor', 'pharmacist', 'items.drug']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('prescription_number', 'like', '%' . $this->search . '%')
                  ->orWhereHas('patient', function($q2) {
                      $q2->where('name', 'like', '%' . $this->search . '%')
                         ->orWhere('medical_record_number', 'like', '%' . $this->search . '%');
                  });
            });
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->patientFilter) {
            $query->where('patient_id', $this->patientFilter);
        }

        $prescriptions = $query->orderByDesc('created_at')->paginate(15);

        $patients = Patient::where('status', 'active')->orderBy('name')->get();
        $doctors = Staff::doctors()->active()->orderBy('name')->get();
        $drugs = Drug::active()->orderBy('name')->get();

        return view('livewire.prescription-management', [
            'prescriptions' => $prescriptions,
            'patients' => $patients,
            'doctors' => $doctors,
            'drugs' => $drugs,
            'statuses' => PrescriptionStatus::cases(),
        ]);
    }
}
