<?php

namespace App\Livewire;

use App\Models\Prescription;
use App\Services\PrescriptionValidationService;
use App\Services\DrugInteractionService;
use App\Services\AllergyCheckService;
use App\Enums\PrescriptionStatus;
use Livewire\Component;

class PrescriptionValidation extends Component
{
    public $prescriptionId;
    public $prescription;
    public $validationResult = null;
    public $pharmacyNotes = '';
    public $rejectionReason = '';

    protected PrescriptionValidationService $validationService;

    public function mount($id)
    {
        $this->prescriptionId = $id;
        $this->loadPrescription();
    }

    public function loadPrescription()
    {
        $this->prescription = Prescription::with([
            'patient',
            'doctor',
            'items.drug',
            'items.drug.stocks',
        ])->findOrFail($this->prescriptionId);
    }

    public function validatePrescription()
    {
        $this->validationService = app(PrescriptionValidationService::class);
        
        $this->validationResult = $this->validationService->validatePrescription($this->prescription);
        
        $this->loadPrescription(); // Reload untuk update flags
    }

    public function approve()
    {
        $this->validate([
            'pharmacyNotes' => 'nullable|string|max:1000',
        ]);

        try {
            $this->validationService = app(PrescriptionValidationService::class);
            $pharmacistId = auth()->id() ?? 1; // TODO: Get from auth
            
            $success = $this->validationService->approvePrescription(
                $this->prescription,
                $pharmacistId,
                $this->pharmacyNotes
            );

            if ($success) {
                session()->flash('message', 'Resep berhasil divalidasi.');
                return $this->redirect(route('prescriptions.index'), navigate: true);
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal memvalidasi resep: ' . $e->getMessage());
        }
    }

    public function reject()
    {
        $this->validate([
            'rejectionReason' => 'required|string|min:10|max:1000',
        ], [
            'rejectionReason.required' => 'Alasan penolakan harus diisi',
            'rejectionReason.min' => 'Alasan penolakan minimal 10 karakter',
        ]);

        try {
            $this->validationService = app(PrescriptionValidationService::class);
            $pharmacistId = auth()->id() ?? 1; // TODO: Get from auth
            
            $success = $this->validationService->rejectPrescription(
                $this->prescription,
                $pharmacistId,
                $this->rejectionReason
            );

            if ($success) {
                session()->flash('message', 'Resep telah ditolak.');
                return $this->redirect(route('prescriptions.index'), navigate: true);
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menolak resep: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.prescription-validation');
    }
}
