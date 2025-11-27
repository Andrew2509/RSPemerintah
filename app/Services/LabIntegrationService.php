<?php

namespace App\Services;

use App\Models\Lab;
use App\Models\LabOrder;
use App\Models\LabResult;
use App\Models\LabSample;
use App\Enums\LabStatus;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LabIntegrationService
{
    /**
     * Kirim order ke lab eksternal via API
     */
    public function sendOrderToExternalLab(LabOrder $order): bool
    {
        if (!$order->lab->isExternal()) {
            return false;
        }

        $lab = $order->lab;

        try {
            $payload = $this->prepareOrderPayload($order);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $lab->api_key,
                'Content-Type' => 'application/json',
            ])
            ->timeout(30)
            ->post($lab->api_endpoint . '/orders', $payload);

            if ($response->successful()) {
                $data = $response->json();
                
                // Update order dengan tracking ID dari lab eksternal
                if (isset($data['tracking_id'])) {
                    $order->update([
                        'status' => LabStatus::RECEIVED,
                    ]);
                }

                Log::info('Lab order sent to external lab', [
                    'order_id' => $order->id,
                    'lab_id' => $lab->id,
                    'response' => $data,
                ]);

                return true;
            } else {
                Log::error('Failed to send lab order to external lab', [
                    'order_id' => $order->id,
                    'lab_id' => $lab->id,
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                return false;
            }
        } catch (\Exception $e) {
            Log::error('Exception sending lab order to external lab', [
                'order_id' => $order->id,
                'lab_id' => $lab->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Fetch hasil dari lab eksternal (simulasi polling)
     */
    public function fetchResultsFromExternalLab(Lab $lab): array
    {
        if (!$lab->isExternal()) {
            return [];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $lab->api_key,
            ])
            ->timeout(30)
            ->get($lab->api_endpoint . '/results/pending');

            if ($response->successful()) {
                $results = $response->json('data', []);
                
                $processed = [];
                foreach ($results as $resultData) {
                    $processed[] = $this->processExternalResult($resultData, $lab);
                }

                return $processed;
            }

            return [];
        } catch (\Exception $e) {
            Log::error('Exception fetching results from external lab', [
                'lab_id' => $lab->id,
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }

    /**
     * Simulasi: Fetch hasil untuk order tertentu
     */
    public function fetchOrderResults(LabOrder $order): ?LabResult
    {
        if (!$order->lab->isExternal()) {
            return null;
        }

        // Simulasi: Generate hasil untuk testing
        if (app()->environment('local')) {
            return $this->simulateExternalResult($order);
        }

        // Real API call
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $order->lab->api_key,
            ])
            ->get($order->lab->api_endpoint . '/orders/' . $order->order_number . '/results');

            if ($response->successful()) {
                $resultData = $response->json('data');
                return $this->processExternalResult($resultData, $order->lab);
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Exception fetching order results', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Prepare payload untuk order ke lab eksternal
     */
    protected function prepareOrderPayload(LabOrder $order): array
    {
        $samples = [];
        foreach ($order->labSamples as $sample) {
            $samples[] = [
                'sample_barcode' => $sample->sample_barcode,
                'test_code' => $sample->labTest->test_code,
                'test_name' => $sample->labTest->test_name,
                'tube_type' => $sample->tube_type,
            ];
        }

        return [
            'order_number' => $order->order_number,
            'patient' => [
                'mrn' => $order->patient->medical_record_number,
                'name' => $order->patient->full_name,
                'birth_date' => $order->patient->birth_date?->format('Y-m-d'),
                'gender' => $order->patient->gender,
            ],
            'doctor' => $order->doctor ? [
                'name' => $order->doctor->name,
                'license' => $order->doctor->license_number,
            ] : null,
            'samples' => $samples,
            'order_type' => $order->order_type,
            'clinical_notes' => $order->clinical_notes,
            'ordered_at' => $order->ordered_at->toIso8601String(),
        ];
    }

    /**
     * Process hasil dari lab eksternal
     */
    protected function processExternalResult(array $resultData, Lab $lab): ?LabResult
    {
        // Cari order berdasarkan order_number atau tracking_id
        $order = LabOrder::where('order_number', $resultData['order_number'] ?? '')
            ->orWhere('id', $resultData['order_id'] ?? 0)
            ->first();

        if (!$order) {
            Log::warning('Order not found for external lab result', ['result_data' => $resultData]);
            return null;
        }

        // Cari atau buat sample
        $sample = LabSample::where('sample_barcode', $resultData['sample_barcode'] ?? '')
            ->where('lab_order_id', $order->id)
            ->first();

        // Cari test
        $test = \App\Models\LabTest::where('test_code', $resultData['test_code'] ?? '')->first();
        if (!$test) {
            Log::warning('Test not found for external lab result', ['result_data' => $resultData]);
            return null;
        }

        // Buat atau update result
        $result = LabResult::updateOrCreate(
            [
                'lab_order_id' => $order->id,
                'lab_test_id' => $test->id,
            ],
            [
                'lab_sample_id' => $sample?->id,
                'result_value' => $resultData['result_value'] ?? null,
                'result_unit' => $resultData['result_unit'] ?? null,
                'result_text' => $resultData['result_text'] ?? null,
                'result_status' => $this->determineResultStatus($resultData),
                'reference_range' => $resultData['reference_range'] ?? $test->normal_range,
                'interpretation' => $resultData['interpretation'] ?? null,
                'result_date' => isset($resultData['result_date']) 
                    ? \Carbon\Carbon::parse($resultData['result_date']) 
                    : now(),
                'raw_data' => $resultData,
            ]
        );

        // Update order status
        if ($order->status !== LabStatus::COMPLETED) {
            $order->update([
                'status' => LabStatus::COMPLETED,
                'completed_at' => now(),
            ]);
        }

        // Update sample status
        if ($sample) {
            $sample->updateStatus(LabStatus::COMPLETED);
        }

        return $result;
    }

    /**
     * Simulasi hasil untuk testing (development only)
     */
    protected function simulateExternalResult(LabOrder $order): ?LabResult
    {
        $sample = $order->labSamples->first();
        if (!$sample) {
            return null;
        }

        $test = $sample->labTest;
        
        // Generate nilai simulasi berdasarkan test
        $resultValue = $this->generateSimulatedValue($test);
        $resultStatus = $this->determineResultStatus([
            'result_value' => $resultValue,
            'reference_range' => $test->normal_range,
        ]);

        $result = LabResult::create([
            'lab_order_id' => $order->id,
            'lab_sample_id' => $sample->id,
            'lab_test_id' => $test->id,
            'result_value' => $resultValue,
            'result_unit' => $test->unit,
            'result_text' => $resultValue . ' ' . $test->unit,
            'result_status' => $resultStatus,
            'reference_range' => $test->normal_range,
            'result_date' => now(),
            'raw_data' => [
                'simulated' => true,
                'generated_at' => now()->toIso8601String(),
            ],
        ]);

        $order->update([
            'status' => LabStatus::COMPLETED,
            'completed_at' => now(),
        ]);

        $sample->updateStatus(LabStatus::COMPLETED);

        return $result;
    }

    /**
     * Generate nilai simulasi untuk testing
     */
    protected function generateSimulatedValue(LabTest $test): string
    {
        // Simulasi nilai berdasarkan kategori test
        $category = strtolower($test->category ?? '');
        
        if (str_contains($category, 'hematologi') || str_contains($test->test_name, 'hemoglobin')) {
            return (string) rand(12, 16); // Hb normal range
        }
        
        if (str_contains($category, 'kimia') || str_contains($test->test_name, 'glukosa')) {
            return (string) rand(70, 100); // Glukosa puasa
        }
        
        if (str_contains($test->test_name, 'kolesterol')) {
            return (string) rand(150, 200);
        }
        
        // Default
        return (string) rand(1, 100);
    }

    /**
     * Tentukan status hasil (normal/abnormal/critical)
     */
    protected function determineResultStatus(array $resultData): ?string
    {
        if (!isset($resultData['result_value']) || !isset($resultData['reference_range'])) {
            return null;
        }

        // Parse reference range (format: "min-max" atau "value")
        $range = $resultData['reference_range'];
        $value = (float) $resultData['result_value'];

        if (preg_match('/(\d+\.?\d*)\s*-\s*(\d+\.?\d*)/', $range, $matches)) {
            $min = (float) $matches[1];
            $max = (float) $matches[2];
            
            if ($value < $min * 0.5 || $value > $max * 1.5) {
                return 'critical';
            } elseif ($value < $min || $value > $max) {
                return 'abnormal';
            } else {
                return 'normal';
            }
        }

        return 'normal';
    }
}
