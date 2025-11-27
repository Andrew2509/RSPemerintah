<?php

namespace App\Services;

use App\Models\Prescription;
use App\Services\DrugInteractionService;
use App\Services\AllergyCheckService;
use Illuminate\Support\Facades\DB;

class PrescriptionValidationService
{
    protected DrugInteractionService $interactionService;
    protected AllergyCheckService $allergyService;

    public function __construct(
        DrugInteractionService $interactionService,
        AllergyCheckService $allergyService
    ) {
        $this->interactionService = $interactionService;
        $this->allergyService = $allergyService;
    }

    /**
     * Validasi resep lengkap
     */
    public function validatePrescription(Prescription $prescription): array
    {
        $errors = [];
        $warnings = [];
        $info = [];

        // 1. Cek alergi
        $allergyCheck = $this->allergyService->checkPatientAllergies($prescription->patient, $prescription->items);
        if ($allergyCheck['has_risk']) {
            $warnings[] = [
                'type' => 'allergy',
                'message' => 'Pasien memiliki risiko alergi terhadap obat dalam resep',
                'details' => $allergyCheck['risks'],
            ];
            $prescription->has_allergy_risk = true;
        } else {
            $prescription->has_allergy_risk = false;
        }
        $prescription->allergy_checked = true;

        // 2. Cek interaksi obat
        $interactionCheck = $this->interactionService->checkPrescriptionInteractions($prescription);
        if ($interactionCheck['has_interactions']) {
            $warnings[] = [
                'type' => 'interaction',
                'message' => 'Terdapat interaksi obat dalam resep',
                'details' => $interactionCheck['interactions'],
            ];
            $prescription->has_interactions = true;
        } else {
            $prescription->has_interactions = false;
        }
        $prescription->interaction_checked = true;

        // 3. Cek stok obat
        $stockCheck = $this->checkStockAvailability($prescription);
        foreach ($stockCheck['out_of_stock'] as $item) {
            $errors[] = [
                'type' => 'stock',
                'message' => "Obat {$item['drug_name']} stok habis",
                'item_id' => $item['item_id'],
            ];
        }
        foreach ($stockCheck['partial'] as $item) {
            $warnings[] = [
                'type' => 'stock',
                'message' => "Obat {$item['drug_name']} stok terbatas (tersedia: {$item['available']}, dibutuhkan: {$item['required']})",
                'item_id' => $item['item_id'],
            ];
        }

        // 4. Cek kelengkapan data
        if (!$prescription->diagnosis) {
            $warnings[] = [
                'type' => 'data',
                'message' => 'Diagnosis belum diisi',
            ];
        }

        // 5. Cek dosis dan instruksi
        foreach ($prescription->items as $item) {
            if (!$item->dosage) {
                $warnings[] = [
                    'type' => 'data',
                    'message' => "Dosis untuk {$item->drug->name} belum diisi",
                    'item_id' => $item->id,
                ];
            }
            if (!$item->instructions) {
                $warnings[] = [
                    'type' => 'data',
                    'message' => "Instruksi penggunaan untuk {$item->drug->name} belum diisi",
                    'item_id' => $item->id,
                ];
            }
        }

        $prescription->save();

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'warnings' => $warnings,
            'info' => $info,
        ];
    }

    /**
     * Cek ketersediaan stok
     */
    public function checkStockAvailability(Prescription $prescription): array
    {
        $outOfStock = [];
        $partial = [];
        $available = [];

        foreach ($prescription->items as $item) {
            $availableStock = $item->drug->available_stock;
            $required = $item->quantity;

            if ($availableStock >= $required) {
                $available[] = [
                    'item_id' => $item->id,
                    'drug_name' => $item->drug->name,
                    'available' => $availableStock,
                    'required' => $required,
                ];
                $item->updateStockStatus();
            } elseif ($availableStock > 0) {
                $partial[] = [
                    'item_id' => $item->id,
                    'drug_name' => $item->drug->name,
                    'available' => $availableStock,
                    'required' => $required,
                ];
                $item->updateStockStatus();
            } else {
                $outOfStock[] = [
                    'item_id' => $item->id,
                    'drug_name' => $item->drug->name,
                    'required' => $required,
                ];
                $item->updateStockStatus();
            }
        }

        return [
            'available' => $available,
            'partial' => $partial,
            'out_of_stock' => $outOfStock,
        ];
    }

    /**
     * Approve resep
     */
    public function approvePrescription(Prescription $prescription, int $pharmacistId, ?string $notes = null): bool
    {
        try {
            DB::beginTransaction();

            $prescription->status = \App\Enums\PrescriptionStatus::VALIDATED;
            $prescription->pharmacist_id = $pharmacistId;
            $prescription->pharmacy_notes = $notes;
            $prescription->validated_at = now();
            $prescription->save();

            // Update stock status untuk semua items
            foreach ($prescription->items as $item) {
                $item->updateStockStatus();
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Reject resep
     */
    public function rejectPrescription(Prescription $prescription, int $pharmacistId, string $reason): bool
    {
        try {
            $prescription->status = \App\Enums\PrescriptionStatus::REJECTED;
            $prescription->pharmacist_id = $pharmacistId;
            $prescription->rejection_reason = $reason;
            $prescription->save();

            return true;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Dispense resep (serahkan obat)
     */
    public function dispensePrescription(Prescription $prescription, array $dispensedItems): bool
    {
        try {
            DB::beginTransaction();

            foreach ($dispensedItems as $itemData) {
                $item = $prescription->items()->find($itemData['item_id']);
                if ($item) {
                    $item->dispensed_quantity = $itemData['quantity'];
                    $item->save();

                    // Kurangi stok jika bukan external purchase
                    if (!$item->external_purchase) {
                        $this->deductStock($item->drug, $itemData['quantity']);
                    }
                }
            }

            // Cek apakah semua item sudah diserahkan
            $allDispensed = $prescription->items()->every(function ($item) {
                return $item->dispensed_quantity >= $item->quantity;
            });

            if ($allDispensed) {
                $prescription->status = \App\Enums\PrescriptionStatus::DISPENSED;
                $prescription->dispensed_at = now();
            }

            $prescription->save();

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Kurangi stok obat
     */
    protected function deductStock($drug, int $quantity): void
    {
        $stocks = $drug->stocks()
            ->where('quantity', '>', 0)
            ->orderBy('expiry_date', 'asc') // FIFO: First In First Out
            ->get();

        $remaining = $quantity;

        foreach ($stocks as $stock) {
            if ($remaining <= 0) break;

            $deduct = min($remaining, $stock->quantity);
            $stock->quantity -= $deduct;
            $stock->save();

            $remaining -= $deduct;
        }
    }
}

