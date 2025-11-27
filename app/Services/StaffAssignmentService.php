<?php

namespace App\Services;

use App\Enums\PatientClass;
use App\Enums\StaffLevel;
use App\Enums\StaffType;
use App\Models\Patient;
use App\Models\Staff;

class StaffAssignmentService
{
    /**
     * Auto-assign staff untuk pasien berdasarkan kelas
     */
    public function assignStaffToPatient(Patient $patient): bool
    {
        if (!$patient->patient_class) {
            return false;
        }

        $patientClass = PatientClass::from($patient->patient_class);
        $assigned = false;

        // Assign dokter
        if (!$patient->assigned_doctor_id) {
            $doctor = $this->findAvailableDoctor($patientClass);
            if ($doctor) {
                $patient->assigned_doctor_id = $doctor->id;
                $assigned = true;
            }
        }

        // Assign perawat
        if (!$patient->assigned_nurse_id) {
            $nurse = $this->findAvailableNurse($patientClass);
            if ($nurse) {
                $patient->assigned_nurse_id = $nurse->id;
                $assigned = true;
            }
        }

        if ($assigned) {
            $patient->save();
        }

        return $assigned;
    }

    /**
     * Cari dokter yang tersedia sesuai kelas pasien
     */
    protected function findAvailableDoctor(PatientClass $patientClass): ?Staff
    {
        $requiredTypes = $patientClass->getRequiredDoctorType();
        $query = Staff::doctors()->active()->where('is_active', true);

        if (in_array('sub_specialist', $requiredTypes)) {
            // VVIP: butuh sub-specialist
            return $query->whereNotNull('sub_specialization')
                ->where('license_expires_at', '>', now())
                ->first();
        } elseif (in_array('specialist', $requiredTypes) && !in_array('general', $requiredTypes)) {
            // VIP: butuh specialist
            return $query->whereNotNull('specialization')
                ->where('license_expires_at', '>', now())
                ->first();
        } else {
            // Kelas 1-3: bisa general atau specialist
            return $query->where('license_expires_at', '>', now())
                ->first();
        }
    }

    /**
     * Cari perawat yang tersedia sesuai kelas pasien
     */
    protected function findAvailableNurse(PatientClass $patientClass): ?Staff
    {
        $requiredLevel = $patientClass->getRequiredNurseLevel();
        $query = Staff::nurses()->active()->where('is_active', true);

        if ($requiredLevel instanceof StaffLevel) {
            $query->where('level', $requiredLevel->value);
        } elseif (is_array($requiredLevel)) {
            $query->whereIn('level', array_map(fn($l) => $l->value, $requiredLevel));
        }

        return $query->where('license_expires_at', '>', now())
            ->first();
    }

    /**
     * Re-assign staff untuk pasien (jika staff saat ini tidak tersedia)
     */
    public function reassignStaffIfNeeded(Patient $patient): bool
    {
        $reassigned = false;

        // Cek dokter
        if ($patient->assigned_doctor_id) {
            $doctor = Staff::find($patient->assigned_doctor_id);
            if (!$doctor || !$doctor->is_active || !$doctor->isLicenseValid()) {
                $patient->assigned_doctor_id = null;
                $reassigned = true;
            }
        }

        // Cek perawat
        if ($patient->assigned_nurse_id) {
            $nurse = Staff::find($patient->assigned_nurse_id);
            if (!$nurse || !$nurse->is_active || !$nurse->isLicenseValid()) {
                $patient->assigned_nurse_id = null;
                $reassigned = true;
            }
        }

        if ($reassigned) {
            $patient->save();
            $this->assignStaffToPatient($patient);
        }

        return $reassigned;
    }
}
