<?php

namespace App\Livewire;

use App\Enums\LabStatus;
use App\Models\LabSample;
use Livewire\Component;

class LabSampleTracking extends Component
{
    public $barcode = '';
    public $sample = null;
    public $errorMessage = '';

    public function scanBarcode()
    {
        $this->errorMessage = '';
        $this->sample = null;

        if (empty($this->barcode)) {
            $this->errorMessage = 'Masukkan barcode sampel';
            return;
        }

        $this->sample = LabSample::with([
            'labOrder.patient',
            'labOrder.doctor',
            'labOrder.lab',
            'labTest',
            'labResults'
        ])
        ->where('sample_barcode', $this->barcode)
        ->first();

        if (!$this->sample) {
            $this->errorMessage = 'Sampel tidak ditemukan';
        }
    }

    public function updateStatus($status)
    {
        if (!$this->sample) {
            return;
        }

        try {
            $labStatus = LabStatus::from($status);
            $this->sample->updateStatus($labStatus);
            
            // Update order status jika perlu
            $order = $this->sample->labOrder;
            if ($labStatus === LabStatus::COLLECTED && $order->status === LabStatus::PENDING) {
                $order->update([
                    'status' => LabStatus::COLLECTED,
                    'collected_at' => now(),
                ]);
            } elseif ($labStatus === LabStatus::RECEIVED && $order->status === LabStatus::IN_TRANSIT) {
                $order->update(['status' => LabStatus::RECEIVED]);
            } elseif ($labStatus === LabStatus::PROCESSING && $order->status === LabStatus::RECEIVED) {
                $order->update(['status' => LabStatus::PROCESSING]);
            }

            session()->flash('message', 'Status sampel berhasil diperbarui.');
            $this->sample->refresh();
        } catch (\Exception $e) {
            $this->errorMessage = 'Error: ' . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.lab-sample-tracking');
    }
}
