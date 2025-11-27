<?php

namespace App\Livewire;

use App\Enums\LabStatus;
use App\Models\Lab;
use App\Models\LabOrder;
use App\Models\LabSample;
use App\Models\LabTest;
use App\Models\Patient;
use App\Models\Staff;
use App\Services\LabIntegrationService;
use Livewire\Component;
use Livewire\WithPagination;

class LabOrderManagement extends Component
{
    use WithPagination;

    public $showOrderModal = false;
    public $showResultModal = false;
    public $editingOrderId = null;
    public $selectedOrderId = null;
    public $search = '';
    public $statusFilter = '';
    public $labFilter = '';

    // Order form fields
    public $patient_id = '';
    public $doctor_id = '';
    public $lab_id = '';
    public $order_type = 'routine';
    public $selected_tests = [];
    public $clinical_notes = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'labFilter' => ['except' => ''],
    ];

    public function mount()
    {
        $this->resetOrderForm();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingLabFilter()
    {
        $this->resetPage();
    }

    public function openOrderModal($orderId = null)
    {
        $this->editingOrderId = $orderId;
        if ($orderId) {
            $order = LabOrder::findOrFail($orderId);
            $this->patient_id = $order->patient_id;
            $this->doctor_id = $order->doctor_id;
            $this->lab_id = $order->lab_id;
            $this->order_type = $order->order_type;
            $this->selected_tests = $order->labSamples->pluck('lab_test_id')->toArray();
            $this->clinical_notes = $order->clinical_notes;
        } else {
            $this->resetOrderForm();
        }
        $this->showOrderModal = true;
    }

    public function openResultModal($orderId)
    {
        $this->selectedOrderId = $orderId;
        $this->showResultModal = true;
    }

    public function closeOrderModal()
    {
        $this->showOrderModal = false;
        $this->editingOrderId = null;
        $this->resetOrderForm();
    }

    public function closeResultModal()
    {
        $this->showResultModal = false;
        $this->selectedOrderId = null;
    }

    public function resetOrderForm()
    {
        $this->patient_id = '';
        $this->doctor_id = '';
        $this->lab_id = '';
        $this->order_type = 'routine';
        $this->selected_tests = [];
        $this->clinical_notes = '';
    }

    public function saveOrder()
    {
        $this->validate([
            'patient_id' => 'required|exists:patients,id',
            'lab_id' => 'required|exists:labs,id',
            'order_type' => 'required|in:routine,urgent,stat',
            'selected_tests' => 'required|array|min:1',
            'selected_tests.*' => 'exists:lab_tests,id',
        ]);

        $order = LabOrder::create([
            'order_number' => LabOrder::generateOrderNumber(),
            'patient_id' => $this->patient_id,
            'doctor_id' => $this->doctor_id ?: null,
            'lab_id' => $this->lab_id,
            'order_type' => $this->order_type,
            'status' => LabStatus::PENDING,
            'ordered_at' => now(),
            'clinical_notes' => $this->clinical_notes ?: null,
            'ordered_by' => auth()->check() ? auth()->id() : null,
        ]);

        // Create samples untuk setiap test
        foreach ($this->selected_tests as $testId) {
            $test = LabTest::find($testId);
            LabSample::create([
                'lab_order_id' => $order->id,
                'lab_test_id' => $testId,
                'sample_barcode' => LabSample::generateBarcode(),
                'status' => LabStatus::PENDING,
            ]);
        }

        // Jika lab eksternal, kirim via API
        $lab = Lab::find($this->lab_id);
        if ($lab->isExternal()) {
            $service = new LabIntegrationService();
            $service->sendOrderToExternalLab($order);
        }

        session()->flash('message', 'Order lab berhasil dibuat.');
        $this->closeOrderModal();
    }

    public function collectSample($sampleId)
    {
        $sample = LabSample::findOrFail($sampleId);
        $sample->updateStatus(LabStatus::COLLECTED, 'Sampel dikumpulkan');
        $sample->collected_by = auth()->check() ? auth()->id() : null;
        $sample->save();
        
        $order = $sample->labOrder;
        if ($order->status === LabStatus::PENDING) {
            $order->update([
                'status' => LabStatus::COLLECTED,
                'collected_at' => now(),
            ]);
        }

        session()->flash('message', 'Sampel berhasil dikumpulkan.');
    }

    public function sendToLab($orderId)
    {
        $order = LabOrder::findOrFail($orderId);
        
        foreach ($order->labSamples as $sample) {
            if ($sample->status === LabStatus::COLLECTED) {
                $sample->updateStatus(LabStatus::IN_TRANSIT);
            }
        }

        $order->update(['status' => LabStatus::IN_TRANSIT]);

        // Jika lab eksternal, kirim via API
        if ($order->lab->isExternal()) {
            $service = new LabIntegrationService();
            $service->sendOrderToExternalLab($order);
        }

        session()->flash('message', 'Sampel dikirim ke laboratorium.');
    }

    public function fetchResults($orderId)
    {
        $order = LabOrder::findOrFail($orderId);
        
        if ($order->lab->isExternal()) {
            $service = new LabIntegrationService();
            $result = $service->fetchOrderResults($order);
            
            if ($result) {
                session()->flash('message', 'Hasil lab berhasil diambil.');
            } else {
                session()->flash('error', 'Hasil lab belum tersedia.');
            }
        } else {
            session()->flash('error', 'Fitur ini hanya untuk lab eksternal.');
        }
    }

    public function render()
    {
        $query = LabOrder::with(['patient', 'lab', 'doctor', 'labSamples.labTest']);

        if ($this->search) {
            $query->whereHas('patient', function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('medical_record_number', 'like', '%' . $this->search . '%');
            })->orWhere('order_number', 'like', '%' . $this->search . '%');
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->labFilter) {
            $query->where('lab_id', $this->labFilter);
        }

        $orders = $query->orderByDesc('ordered_at')->paginate(15);

        // Get available data for dropdowns
        $patients = Patient::where('status', 'active')->orderBy('name')->get();
        $doctors = Staff::doctors()->active()->orderBy('name')->get();
        $labs = Lab::where('is_active', true)->orderBy('lab_name')->get();
        $tests = LabTest::where('is_active', true)->orderBy('test_name')->get();

        return view('livewire.lab-order-management', [
            'orders' => $orders,
            'patients' => $patients,
            'doctors' => $doctors,
            'labs' => $labs,
            'tests' => $tests,
            'statuses' => LabStatus::cases(),
        ]);
    }
}
