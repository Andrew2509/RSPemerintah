<?php

namespace App\Livewire;

use App\Models\LabResult;
use App\Models\Patient;
use Livewire\Component;

class PatientLabHistory extends Component
{
    public $patientId;
    public $patient;
    public $selectedTestId = null;
    public $chartData = [];

    public function mount($id)
    {
        $this->patientId = $id;
        $this->patient = Patient::findOrFail($id);
        $this->loadChartData();
    }

    public function updatedSelectedTestId()
    {
        $this->loadChartData();
    }

    public function loadChartData()
    {
        $query = LabResult::whereHas('labOrder', function($q) {
            $q->where('patient_id', $this->patientId);
        })
        ->where('is_verified', true)
        ->with(['labTest', 'labOrder']);

        if ($this->selectedTestId) {
            $query->where('lab_test_id', $this->selectedTestId);
        }

        $results = $query->orderBy('result_date')->get();

        // Group by test untuk chart
        $grouped = $results->groupBy('lab_test_id');
        $this->chartData = [];

        foreach ($grouped as $testId => $testResults) {
            $test = $testResults->first()->labTest;
            $this->chartData[] = [
                'test' => $test,
                'data' => $testResults->map(function($result) {
                    return [
                        'date' => $result->result_date->format('Y-m-d'),
                        'value' => is_numeric($result->result_value) ? (float) $result->result_value : 0,
                        'status' => $result->result_status,
                        'reference_range' => $result->reference_range,
                    ];
                })->toArray(),
            ];
        }
    }

    public function render()
    {
        $allResults = LabResult::whereHas('labOrder', function($q) {
            $q->where('patient_id', $this->patientId);
        })
        ->with(['labTest', 'labOrder', 'labOrder.lab'])
        ->orderByDesc('result_date')
        ->get();

        $availableTests = $allResults->pluck('labTest')->unique('id');

        return view('livewire.patient-lab-history', [
            'allResults' => $allResults,
            'availableTests' => $availableTests,
        ]);
    }
}
