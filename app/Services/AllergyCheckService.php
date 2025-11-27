<?php

namespace App\Services;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Collection;

class AllergyCheckService
{
    /**
     * Cek alergi pasien terhadap obat dalam resep
     */
    public function checkPatientAllergies(Patient $patient, Collection $prescriptionItems): array
    {
        $risks = [];
        $hasRisk = false;

        // Ambil data alergi pasien
        $patientAllergies = $this->getPatientAllergies($patient);

        if (empty($patientAllergies)) {
            return [
                'has_risk' => false,
                'risks' => [],
            ];
        }

        // Cek setiap item resep
        foreach ($prescriptionItems as $item) {
            $drug = $item->drug;
            $allergyMatch = $this->checkDrugAllergy($drug, $patientAllergies);

            if ($allergyMatch) {
                $hasRisk = true;
                $risks[] = [
                    'drug_name' => $drug->name,
                    'generic_name' => $drug->generic_name,
                    'allergy_type' => $allergyMatch['type'],
                    'allergy_details' => $allergyMatch['details'],
                    'severity' => $allergyMatch['severity'] ?? 'unknown',
                ];
            }
        }

        return [
            'has_risk' => $hasRisk,
            'risks' => $risks,
        ];
    }

    /**
     * Ambil data alergi pasien
     */
    protected function getPatientAllergies(Patient $patient): array
    {
        $allergies = [];

        // Ambil dari allergy_details (JSON)
        if ($patient->allergy_details) {
            $allergyData = is_string($patient->allergy_details) 
                ? json_decode($patient->allergy_details, true) 
                : $patient->allergy_details;

            if (is_array($allergyData)) {
                foreach ($allergyData as $allergy) {
                    $allergies[] = [
                        'name' => $allergy['name'] ?? $allergy,
                        'type' => $allergy['type'] ?? 'drug',
                        'severity' => $allergy['severity'] ?? 'moderate',
                        'details' => $allergy['details'] ?? null,
                    ];
                }
            }
        }

        return $allergies;
    }

    /**
     * Cek apakah obat cocok dengan alergi pasien
     */
    protected function checkDrugAllergy($drug, array $patientAllergies): ?array
    {
        $drugName = strtolower($drug->name);
        $genericName = strtolower($drug->generic_name ?? '');

        foreach ($patientAllergies as $allergy) {
            $allergyName = strtolower($allergy['name'] ?? '');

            // Cek nama obat
            if (str_contains($drugName, $allergyName) || str_contains($allergyName, $drugName)) {
                return $allergy;
            }

            // Cek nama generik
            if ($genericName && (str_contains($genericName, $allergyName) || str_contains($allergyName, $genericName))) {
                return $allergy;
            }

            // Cek kontraindikasi obat
            if ($drug->contraindications) {
                $contraindications = strtolower($drug->contraindications);
                if (str_contains($contraindications, $allergyName)) {
                    return $allergy;
                }
            }
        }

        return null;
    }

    /**
     * Cek alergi untuk satu obat
     */
    public function checkSingleDrugAllergy(Patient $patient, $drug): ?array
    {
        $patientAllergies = $this->getPatientAllergies($patient);
        return $this->checkDrugAllergy($drug, $patientAllergies);
    }
}

