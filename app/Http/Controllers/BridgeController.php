<?php

namespace App\Http\Controllers;

use App\Services\BPJSVClaimService;
use App\Services\SISRUTEService;
use App\Services\SatuSehatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * @OA\Info(
 *     title="RSPemerintah Government Bridge",
 *     version="1.0",
 *     description="API untuk meneruskan request ke BPJS VClaim, SISRUTE, dan SATUSEHAT/Kemenkes agar integrasi data masyarakat dijalankan secara otomatis."
 * )
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="Base URL layanan"
 * )
 * @OA\Tag(
 *     name="Bridge: BPJS VClaim",
 *     description="Endpoint untuk BPJS VClaim (peserta, klaim, monitoring klaim)."
 * )
 * @OA\Tag(
 *     name="Bridge: SISRUTE",
 *     description="Endpoint untuk SISRUTE (referral masuk, referral keluar, update status)."
 * )
 * @OA\Tag(
 *     name="Bridge: SatuSehat",
 *     description="Endpoint untuk SatuSehat/Kemenkes demi exchange data FHIR."
 * )
 */
class BridgeController extends Controller
{
    public function __construct(
        protected BPJSVClaimService $bpjs,
        protected SISRUTEService $sisrute,
        protected SatuSehatService $satuSehat,
    ) {
    }

    /**
     * @OA\Get(
     *     path="/api/bridge/bpjs/peserta",
     *     tags={"Bridge: BPJS VClaim"},
     *     summary="Cari data peserta BPJS",
     *     description="Mencari peserta berdasarkan nomor kartu dan tanggal pelayanan agar informasi identitas bisa dikirimkan ke sistem pemerintah.",
     *     @OA\Parameter(
     *         name="no_kartu",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string"),
     *         description="Nomor kartu peserta BPJS."
     *     ),
     *     @OA\Parameter(
     *         name="tgl_pelayanan",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string", format="date"),
     *         description="Tanggal pelayanan yang akan diverifikasi."
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Data peserta berhasil diperoleh dan disalurkan.",
     *         @OA\JsonContent(ref="#/components/schemas/BridgeResponse")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validasi parameter gagal.",
     *         @OA\JsonContent(ref="#/components/schemas/ValidationError")
     *     )
     * )
     */
    public function peserta(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'no_kartu' => 'required|string',
            'tgl_pelayanan' => 'required|date',
        ]);

        return $this->respond($this->bpjs->searchPeserta(
            $validated['no_kartu'],
            $validated['tgl_pelayanan']
        ));
    }

    /**
     * @OA\Post(
     *     path="/api/bridge/bpjs/klaim",
     *     tags={"Bridge: BPJS VClaim"},
     *     summary="Submit klaim BPJS VClaim",
     *     description="Meneruskan payload klaim ke BPJS agar klaim pasien tertangani secara otomatis.",
     *     @OA\RequestBody(
     *         required=true,
     *         description="Payload sesuai dokumentasi klaim BPJS VClaim.",
     *         @OA\JsonContent(ref="#/components/schemas/BPJSKlaimPayload")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Klaim dikirim dan diterima BPJS.",
     *         @OA\JsonContent(ref="#/components/schemas/BridgeResponse")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Payload kosong atau tidak valid.",
     *         @OA\JsonContent(ref="#/components/schemas/ValidationError")
     *     )
     * )
     */
    public function klaim(Request $request): JsonResponse
    {
        $payload = $this->payloadFromRequest($request);

        return $this->respond($this->bpjs->submitKlaim($payload));
    }

    /**
     * @OA\Get(
     *     path="/api/bridge/bpjs/monitoring-klaim",
     *     tags={"Bridge: BPJS VClaim"},
     *     summary="Monitoring klaim BPJS VClaim",
     *     description="Meminta daftar klaim dari BPJS berdasarkan rentang tanggal.",
     *     @OA\Parameter(
     *         name="tgl_mulai",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string", format="date"),
     *         description="Tanggal awal monitoring."
     *     ),
     *     @OA\Parameter(
     *         name="tgl_akhir",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string", format="date"),
     *         description="Tanggal akhir monitoring."
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Ringkasan klaim dikirim ke klien.",
     *         @OA\JsonContent(ref="#/components/schemas/BridgeResponse")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validasi rentang tanggal gagal.",
     *         @OA\JsonContent(ref="#/components/schemas/ValidationError")
     *     )
     * )
     */
    public function monitoringKlaim(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tgl_mulai' => 'required|date',
            'tgl_akhir' => 'required|date',
        ]);

        return $this->respond($this->bpjs->monitoringKlaim(
            $validated['tgl_mulai'],
            $validated['tgl_akhir']
        ));
    }

    /**
     * @OA\Get(
     *     path="/api/bridge/sisrute/referral-masuk",
     *     tags={"Bridge: SISRUTE"},
     *     summary="Tarik referral masuk dari SISRUTE",
     *     description="Membaca referral masuk dengan query string yang ditentukan oleh SISRUTE.",
     *     @OA\Parameter(
     *         name="filter",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="string"),
     *         description="Filter query (contoh: tanggal rujukan atau nomor registrasi)."
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Daftar referral masuk diteruskan.",
     *         @OA\JsonContent(ref="#/components/schemas/BridgeResponse")
     *     )
     * )
     */
    public function referralMasuk(Request $request): JsonResponse
    {
        return $this->respond($this->sisrute->referralMasuk($request->query()));
    }

    /**
     * @OA\Post(
     *     path="/api/bridge/sisrute/referral-keluar",
     *     tags={"Bridge: SISRUTE"},
     *     summary="Kirim referral keluar ke SISRUTE",
     *     description="Menyalurkan referral keluar rumah sakit ke sistem SISRUTE.",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/SISRUTEPayload")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Referral keluar berhasil dikirim.",
     *         @OA\JsonContent(ref="#/components/schemas/BridgeResponse")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Payload referral kosong.",
     *         @OA\JsonContent(ref="#/components/schemas/ValidationError")
     *     )
     * )
     */
    public function referralKeluar(Request $request): JsonResponse
    {
        $payload = $this->payloadFromRequest($request);

        return $this->respond($this->sisrute->referralKeluar($payload));
    }

    /**
     * @OA\Put(
     *     path="/api/bridge/sisrute/referral/{id}/status",
     *     tags={"Bridge: SISRUTE"},
     *     summary="Perbarui status referral SISRUTE",
     *     description="Memperbarui data status referral dengan catatan ke sistem pemerintah.",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string"),
     *         description="Identitas referral yang ingin di-update."
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string"),
     *             @OA\Property(property="notes", type="string", nullable=true)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Status referral diperbarui.",
     *         @OA\JsonContent(ref="#/components/schemas/BridgeResponse")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validasi status gagal.",
     *         @OA\JsonContent(ref="#/components/schemas/ValidationError")
     *     )
     * )
     */
    public function updateReferralStatus(Request $request, string $id): JsonResponse
    {
        $payload = $request->validate([
            'status' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        return $this->respond($this->sisrute->updateReferralStatus($id, $payload));
    }

    /**
     * @OA\Get(
     *     path="/api/bridge/satusehat/patient",
     *     tags={"Bridge: SatuSehat"},
     *     summary="Cari pasien di SatuSehat",
     *     description="Mengambil data pasien SatuSehat berdasarkan NIK.",
     *     @OA\Parameter(
     *         name="nik",
     *         in="query",
     *         required=true,
     *         @OA\Schema(type="string"),
     *         description="Nomor induk kependudukan pasien."
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Data pasien SatuSehat didapat.",
     *         @OA\JsonContent(ref="#/components/schemas/BridgeResponse")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="NIK tidak diisi.",
     *         @OA\JsonContent(ref="#/components/schemas/ValidationError")
     *     )
     * )
     */
    public function satusehatPatient(Request $request): JsonResponse
    {
        $validated = $request->validate(['nik' => 'required|string']);

        return $this->respond($this->satuSehat->patientByNik($validated['nik']));
    }

    /**
     * @OA\Post(
     *     path="/api/bridge/satusehat/encounter",
     *     tags={"Bridge: SatuSehat"},
     *     summary="Kirim encounter ke SatuSehat",
     *     description="Menyalurkan encounter pasien ke server SatuSehat (FHIR Encounter).",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/SatuSehatPayload")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Encounter berhasil diteruskan.",
     *         @OA\JsonContent(ref="#/components/schemas/BridgeResponse")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Payload encounter kosong.",
     *         @OA\JsonContent(ref="#/components/schemas/ValidationError")
     *     )
     * )
     */
    public function satusehatEncounter(Request $request): JsonResponse
    {
        $payload = $this->payloadFromRequest($request);

        return $this->respond($this->satuSehat->encounter($payload));
    }

    /**
     * @OA\Post(
     *     path="/api/bridge/satusehat/condition",
     *     tags={"Bridge: SatuSehat"},
     *     summary="Kirim condition ke SatuSehat",
     *     description="Mencatat kondisi medis pasien (Condition) ke SatuSehat.",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/SatuSehatPayload")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Condition diteruskan ke SatuSehat.",
     *         @OA\JsonContent(ref="#/components/schemas/BridgeResponse")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Payload condition kosong.",
     *         @OA\JsonContent(ref="#/components/schemas/ValidationError")
     *     )
     * )
     */
    public function satusehatCondition(Request $request): JsonResponse
    {
        $payload = $this->payloadFromRequest($request);

        return $this->respond($this->satuSehat->condition($payload));
    }

    /**
     * @OA\Post(
     *     path="/api/bridge/satusehat/observation",
     *     tags={"Bridge: SatuSehat"},
     *     summary="Kirim observation",
     *     description="Meneruskan data observation (pemeriksaan/lab) ke SatuSehat.",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/SatuSehatPayload")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Observation dikirim.",
     *         @OA\JsonContent(ref="#/components/schemas/BridgeResponse")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Payload observation kosong.",
     *         @OA\JsonContent(ref="#/components/schemas/ValidationError")
     *     )
     * )
     */
    public function satusehatObservation(Request $request): JsonResponse
    {
        $payload = $this->payloadFromRequest($request);

        return $this->respond($this->satuSehat->observation($payload));
    }

    /**
     * @OA\Post(
     *     path="/api/bridge/satusehat/medication",
     *     tags={"Bridge: SatuSehat"},
     *     summary="Kirim medication",
     *     description="Menyalurkan informasi obat (Medication) ke SatuSehat untuk pencatatan pemerintah.",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/SatuSehatPayload")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Medication sukses dikirim.",
     *         @OA\JsonContent(ref="#/components/schemas/BridgeResponse")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Payload medication kosong.",
     *         @OA\JsonContent(ref="#/components/schemas/ValidationError")
     *     )
     * )
     */
    public function satusehatMedication(Request $request): JsonResponse
    {
        $payload = $this->payloadFromRequest($request);

        return $this->respond($this->satuSehat->medication($payload));
    }

    protected function respond(array $result): JsonResponse
    {
        $status = $result['status_code'] ?? 200;
        $payload = [
            'data' => $result['body'] ?? null,
            'meta' => [
                'status_code' => $status,
                'error' => $result['error'] ?? null,
            ],
        ];

        return response()->json($payload, $status);
    }

    protected function payloadFromRequest(Request $request): array
    {
        $payload = $request->all();

        if (empty($payload)) {
            throw ValidationException::withMessages([
                'body' => 'Payload tidak boleh kosong.',
            ]);
        }

        return $payload;
    }
}

