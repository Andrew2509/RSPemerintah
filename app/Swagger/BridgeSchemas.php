<?php

namespace App\Swagger;

/**
 * @OA\Schema(
 *     schema="BridgeResponse",
 *     type="object",
 *     description="Struktur respons penjembatan ke sistem pemerintah.",
 *     @OA\Property(property="data", type="object", description="Payload dari sistem pemerintah."),
 *     @OA\Property(
 *         property="meta",
 *         type="object",
 *         @OA\Property(property="status_code", type="integer"),
 *         @OA\Property(property="error", type="object", nullable=true)
 *     )
 * )
 *
 * @OA\Schema(
 *     schema="ValidationError",
 *     type="object",
 *     @OA\Property(property="message", type="string"),
 *     @OA\Property(
 *         property="errors",
 *         type="object",
 *         additionalProperties=@OA\Schema(type="array", @OA\Items(type="string"))
 *     )
 * )
 *
 * @OA\Schema(
 *     schema="BPJSKlaimPayload",
 *     type="object",
 *     description="Payload klaim BPJS VClaim sesuai dokumentasi klaim.",
 *     @OA\Property(property="klaim", type="object", description="Root klaim.", example={"nomorKartu":"123456789","tglPelayanan":"2025-11-26"})
 * )
 *
 * @OA\Schema(
 *     schema="SISRUTEPayload",
 *     type="object",
 *     description="Payload referral SISRUTE (keluar/final).",
 *     @OA\Property(property="provinsi", type="string"),
 *     @OA\Property(property="kabupaten", type="string"),
 *     @OA\Property(property="data", type="object", description="Payload tambahan sesuai spesifikasi SISRUTE.")
 * )
 *
 * @OA\Schema(
 *     schema="SatuSehatPayload",
 *     type="object",
 *     description="Payload FHIR yang diteruskan ke SATUSEHAT (Encounter, Condition, Observation, Medication).",
 *     @OA\Property(property="resource", type="object", description="Payload FHIR sesuai tipe masing-masing resource.")
 * )
 */
class BridgeSchemas
{
}

