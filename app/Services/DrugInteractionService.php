<?php

namespace App\Services;

use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\DrugInteraction;
use App\Enums\InteractionSeverity;

class DrugInteractionService
{
    /**
     * Cek interaksi obat dalam resep
     */
    public function checkPrescriptionInteractions(Prescription $prescription): array
    {
        $items = $prescription->items;
        $interactions = [];
        $hasInteractions = false;

        // Cek interaksi antar semua pasangan obat dalam resep
        for ($i = 0; $i < $items->count(); $i++) {
            for ($j = $i + 1; $j < $items->count(); $j++) {
                $item1 = $items[$i];
                $item2 = $items[$j];

                $interaction = $this->checkDrugPairInteraction($item1->drug_id, $item2->drug_id);

                if ($interaction) {
                    $hasInteractions = true;
                    $interactions[] = [
                        'drug1' => $item1->drug->name,
                        'drug2' => $item2->drug->name,
                        'severity' => $interaction->severity,
                        'description' => $interaction->description,
                        'mechanism' => $interaction->mechanism,
                        'management' => $interaction->management,
                    ];
                }
            }
        }

        return [
            'has_interactions' => $hasInteractions,
            'interactions' => $interactions,
        ];
    }

    /**
     * Cek interaksi antara dua obat
     */
    public function checkDrugPairInteraction(int $drug1Id, int $drug2Id): ?DrugInteraction
    {
        return DrugInteraction::where(function ($query) use ($drug1Id, $drug2Id) {
            $query->where(function ($q) use ($drug1Id, $drug2Id) {
                $q->where('drug1_id', $drug1Id)
                  ->where('drug2_id', $drug2Id);
            })->orWhere(function ($q) use ($drug1Id, $drug2Id) {
                $q->where('drug1_id', $drug2Id)
                  ->where('drug2_id', $drug1Id);
            });
        })
        ->where('is_active', true)
        ->first();
    }

    /**
     * Cek interaksi dengan daftar obat
     */
    public function checkMultipleDrugInteractions(array $drugIds): array
    {
        $interactions = [];
        $hasInteractions = false;

        for ($i = 0; $i < count($drugIds); $i++) {
            for ($j = $i + 1; $j < count($drugIds); $j++) {
                $interaction = $this->checkDrugPairInteraction($drugIds[$i], $drugIds[$j]);

                if ($interaction) {
                    $hasInteractions = true;
                    $drug1 = \App\Models\Drug::find($drugIds[$i]);
                    $drug2 = \App\Models\Drug::find($drugIds[$j]);

                    $interactions[] = [
                        'drug1' => $drug1->name,
                        'drug2' => $drug2->name,
                        'severity' => $interaction->severity,
                        'description' => $interaction->description,
                        'mechanism' => $interaction->mechanism,
                        'management' => $interaction->management,
                    ];
                }
            }
        }

        return [
            'has_interactions' => $hasInteractions,
            'interactions' => $interactions,
        ];
    }

    /**
     * Tambah interaksi obat baru
     */
    public function addInteraction(int $drug1Id, int $drug2Id, InteractionSeverity $severity, array $data): DrugInteraction
    {
        // Pastikan drug1_id < drug2_id untuk konsistensi
        if ($drug1Id > $drug2Id) {
            [$drug1Id, $drug2Id] = [$drug2Id, $drug1Id];
        }

        return DrugInteraction::create([
            'drug1_id' => $drug1Id,
            'drug2_id' => $drug2Id,
            'severity' => $severity,
            'description' => $data['description'] ?? null,
            'mechanism' => $data['mechanism'] ?? null,
            'management' => $data['management'] ?? null,
            'references' => $data['references'] ?? null,
            'is_active' => true,
        ]);
    }
}

