<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Bridge: Patients",
 *     description="Endpoint untuk membaca data pasien lokal."
 * )
 */
class PatientController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/patients",
     *     tags={"Bridge: Patients"},
     *     summary="Daftar pasien lengkap",
     *     description="Mengembalikan seluruh kolom dari tabel patients dengan pagination dan filter sederhana.",
     *     @OA\Parameter(
     *         name="medical_record_number",
     *         in="query",
     *         description="Nomor rekam medis untuk mencari langsung satu pasien.",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="nik",
     *         in="query",
     *         description="Nomor induk kependudukan untuk pencarian tunggal.",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Pencarian nama, nomor rekam medis, atau NIK.",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Jumlah baris per halaman.",
     *         @OA\Schema(type="integer", default=50)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Daftar pasien berhasil diambil.",
     *         @OA\JsonContent(ref="#/components/schemas/PatientListResponse")
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = Patient::query();

        foreach (['medical_record_number', 'nik'] as $column) {
            if ($value = $request->query($column)) {
                $query->where($column, $value);
            }
        }

        if ($search = $request->query('search')) {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('medical_record_number', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $perPage = (int) $request->query('per_page', 50);
        $perPage = max(1, min(100, $perPage));

        $patients = $query->orderBy('created_at', 'desc')->paginate($perPage);
        $patients->appends($request->query());

        return response()->json([
            'data' => $patients->items(),
            'meta' => [
                'current_page' => $patients->currentPage(),
                'per_page' => $patients->perPage(),
                'total' => $patients->total(),
                'last_page' => $patients->lastPage(),
            ],
        ]);
    }
}

