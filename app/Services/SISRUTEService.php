<?php

namespace App\Services;

use App\Enums\PatientCategory;
use App\Models\Patient;
use RuntimeException;

class SISRUTEService extends GovernmentBridgeService
{
    protected ?string $apiKey = null;
    protected ?string $secretKey = null;
    protected bool $useMock;

    public function __construct()
    {
        $config = config('government-bridge.services.sisrute', []);
        $this->useMock = (bool) ($config['use_mock'] ?? env('SISRUTE_USE_MOCK', true));
        $baseUrl = $config['base_url'] ?? 'http://127.0.0.1:8002';

        if (! $this->useMock) {
            $this->apiKey = $config['api_key'] ?? throw new RuntimeException('API key SISRUTE tidak diset.');
            $this->secretKey = $config['secret_key'] ?? throw new RuntimeException('Secret key SISRUTE tidak diset.');
        }

        parent::__construct(
            serviceName: 'sisrute',
            baseUrl: $baseUrl,
            defaultHeaders: $this->useMock ? [] : [
                'X-API-Key' => $this->apiKey,
                'X-Secret-Key' => $this->secretKey,
            ]
        );
    }

    public function referralMasuk(array $filters = []): array
    {
        if ($this->useMock) {
            return $this->mockReferralMasuk($filters);
        }

        return $this->sendRequest('GET', 'referral-masuk', [
            'query' => array_filter($filters),
        ]);
    }

    public function referralKeluar(array $payload): array
    {
        if ($this->useMock) {
            return $this->mockReferralKeluar();
        }

        return $this->sendRequest('POST', 'referral-keluar', [
            'json' => $payload,
        ]);
    }

    public function updateReferralStatus(string $referralId, array $payload): array
    {
        if ($this->useMock) {
            return $this->mockUpdateReferralStatus($referralId);
        }

        return $this->sendRequest('PUT', "referral/{$referralId}/status", [
            'json' => $payload,
        ]);
    }

    protected function mockReferralMasuk(array $filters): array
    {
        $query = Patient::referral()->orderByDesc('referral_date');

        if ($filter = $filters['filter'] ?? null) {
            $filter = trim($filter);
            $query->where(function ($builder) use ($filter) {
                $builder->where('referral_number', 'like', "%{$filter}%")
                    ->orWhere('name', 'like', "%{$filter}%")
                    ->orWhere('medical_record_number', 'like', "%{$filter}%")
                    ->orWhere('bpjs_number', 'like', "%{$filter}%")
                    ->orWhere('referring_hospital', 'like', "%{$filter}%");
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $items = $query->limit($filters['limit'] ?? 20)->get();
        $entries = $items->map(fn (Patient $patient) => $this->formatReferralEntry($patient))->all();

        return $this->mockResponse([
            'metaData' => [
                'code' => 200,
                'message' => 'Referral masuk tersedia (mock-database)',
            ],
            'response' => [
                'filters' => $filters,
                'referrals' => $entries,
            ],
        ]);
    }

    protected function formatReferralEntry(Patient $patient): array
    {
        return [
            'referralId' => $patient->referral_number,
            'patientName' => $patient->name,
            'medicalRecordNumber' => $patient->medical_record_number,
            'referringHospital' => $patient->referring_hospital,
            'status' => $patient->status,
            'referralDate' => optional($patient->referral_date)->toDateTimeString(),
            'category' => PatientCategory::tryFrom($patient->category)?->label() ?? $patient->category,
        ];
    }

    protected function mockReferralKeluar(): array
    {
        return $this->mockResponse([
            'metaData' => [
                'code' => 200,
                'message' => 'Referral keluar disimpan (mock)',
            ],
            'response' => [
                'referralId' => 'REF-'.now()->timestamp,
            ],
        ]);
    }

    protected function mockUpdateReferralStatus(string $referralId): array
    {
        return $this->mockResponse([
            'metaData' => [
                'code' => 200,
                'message' => "Status referral {$referralId} diperbarui (mock)",
            ],
            'response' => [
                'referralId' => $referralId,
            ],
        ]);
    }

    protected function mockResponse(array $body): array
    {
        return [
            'status_code' => 200,
            'body' => $body,
        ];
    }
}

