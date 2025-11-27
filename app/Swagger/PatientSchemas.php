<?php

namespace App\Swagger;

/**
 * @OA\Schema(
 *     schema="PatientRecord",
 *     type="object",
 *     description="Representasi lengkap data pasien dari tabel patients.",
 *     @OA\Property(property="medical_record_number", type="string"),
 *     @OA\Property(property="nik", type="string", nullable=true),
 *     @OA\Property(property="name", type="string"),
 *     @OA\Property(property="gender", type="string", enum={"L","P"}),
 *     @OA\Property(property="birth_date", type="string", format="date"),
 *     @OA\Property(property="birth_place", type="string", nullable=true),
 *     @OA\Property(property="address", type="string", nullable=true),
 *     @OA\Property(property="phone", type="string", nullable=true),
 *     @OA\Property(property="email", type="string", nullable=true),
 *     @OA\Property(property="occupation", type="string", nullable=true),
 *     @OA\Property(property="category", type="string"),
 *     @OA\Property(property="bpjs_number", type="string", nullable=true),
 *     @OA\Property(property="bpjs_class", type="string", nullable=true),
 *     @OA\Property(property="bpjs_active_until", type="string", format="date", nullable=true),
 *     @OA\Property(property="insurance_company", type="string", nullable=true),
 *     @OA\Property(property="insurance_policy_number", type="string", nullable=true),
 *     @OA\Property(property="insurance_card_number", type="string", nullable=true),
 *     @OA\Property(property="government_program", type="string", nullable=true),
 *     @OA\Property(property="government_program_number", type="string", nullable=true),
 *     @OA\Property(property="referral_number", type="string", nullable=true),
 *     @OA\Property(property="referring_hospital", type="string", nullable=true),
 *     @OA\Property(property="referral_reason", type="string", nullable=true),
 *     @OA\Property(property="referral_date", type="string", format="date-time", nullable=true),
 *     @OA\Property(property="is_telemedicine", type="boolean"),
 *     @OA\Property(property="telemedicine_platform", type="string", nullable=true),
 *     @OA\Property(property="telemedicine_notes", type="string", nullable=true),
 *     @OA\Property(property="service_type", type="string", nullable=true),
 *     @OA\Property(property="status", type="string"),
 *     @OA\Property(property="allergies", type="string", nullable=true),
 *     @OA\Property(property="medical_history", type="string", nullable=true),
 *     @OA\Property(property="notes", type="string", nullable=true),
 *     @OA\Property(property="created_by", type="integer", nullable=true),
 *     @OA\Property(property="updated_by", type="integer", nullable=true),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time"),
 *     @OA\Property(property="deleted_at", type="string", format="date-time", nullable=true)
 * )
 *
 * @OA\Schema(
 *     schema="PatientListMeta",
 *     type="object",
 *     @OA\Property(property="current_page", type="integer"),
 *     @OA\Property(property="per_page", type="integer"),
 *     @OA\Property(property="total", type="integer"),
 *     @OA\Property(property="last_page", type="integer")
 * )
 *
 * @OA\Schema(
 *     schema="PatientListResponse",
 *     type="object",
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/PatientRecord")),
 *     @OA\Property(property="meta", ref="#/components/schemas/PatientListMeta")
 * )
 */
class PatientSchemas
{
}

