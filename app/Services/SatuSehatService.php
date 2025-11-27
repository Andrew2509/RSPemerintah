<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use App\Models\Patient;
use RuntimeException;

class SatuSehatService extends GovernmentBridgeService
{
    protected string $clientId;
    protected string $clientSecret;
    protected string $organizationId;
    protected string $tokenEndpoint;
    protected int $cacheTtl;
    protected bool $useMock;

    public function __construct()
    {
        $config = config('government-bridge.services.satusehat', []);

        $this->useMock = (bool) ($config['use_mock'] ?? env('SATUSEHAT_USE_MOCK', true));
        $this->clientId = $config['client_id'] ?? throw new RuntimeException('Client ID SATUSEHAT tidak diset.');
        $this->clientSecret = $config['client_secret'] ?? throw new RuntimeException('Client secret SATUSEHAT tidak diset.');
        $this->organizationId = $config['organization_id'] ?? throw new RuntimeException('Organization ID SATUSEHAT tidak diset.');
        $this->tokenEndpoint = $config['token_endpoint'] ?? 'oauth/token';
        $this->cacheTtl = config('government-bridge.cache_ttl', 3600);

        parent::__construct(
            serviceName: 'satusehat',
            baseUrl: $config['base_url'] ?? 'http://127.0.0.1:8003',
            defaultHeaders: [
                'X-Organization-Id' => $this->organizationId,
            ]
        );
    }

    public function patientByNik(string $nik): array
    {
        if ($this->useMock) {
            return $this->mockPatientByNik($nik);
        }

        return $this->sendRequest('GET', 'Patient', $this->withAuth([
            'query' => [
                'identifier' => $nik,
                // beban tambahan agar mock /nik bisa tetap dipanggil
                'nik' => $nik,
            ],
        ]));
    }

    public function encounter(array $payload): array
    {
        return $this->sendRequest('POST', 'Encounter', $this->withAuth([
            'json' => $payload,
        ]));
    }

    public function condition(array $payload): array
    {
        return $this->sendRequest('POST', 'Condition', $this->withAuth([
            'json' => $payload,
        ]));
    }

    public function observation(array $payload): array
    {
        return $this->sendRequest('POST', 'Observation', $this->withAuth([
            'json' => $payload,
        ]));
    }

    public function medication(array $payload): array
    {
        return $this->sendRequest('POST', 'Medication', $this->withAuth([
            'json' => $payload,
        ]));
    }

    protected function withAuth(array $options): array
    {
        $token = $this->getAccessToken();

        $options['headers'] = array_merge($options['headers'] ?? [], [
            'Authorization' => "Bearer {$token}",
        ]);

        return $options;
    }

    protected function getAccessToken(): string
    {
        $cacheKey = 'bridge.satusehat_token';

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $tokenData = $this->requestToken();
        Cache::put($cacheKey, $tokenData['token'], now()->addSeconds($tokenData['ttl']));

        return $tokenData['token'];
    }

    protected function requestToken(): array
    {
        $response = $this->sendRequest('POST', $this->tokenEndpoint, [
            'as_form' => true,
            'form_params' => [
                'grant_type' => 'client_credentials',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
            ],
            'headers' => ['Accept' => 'application/json'],
        ]);

        $body = $response['body'] ?? [];
        $token = data_get($body, 'access_token');
        $expires = (int) data_get($body, 'expires_in', $this->cacheTtl);

        if (! $token) {
            throw new RuntimeException('Tidak dapat mengambil token SATUSEHAT.');
        }

        $ttl = max(60, min($expires - 30, $this->cacheTtl));

        return [
            'token' => $token,
            'ttl' => $ttl,
        ];
    }

    protected function mockPatientByNik(string $nik): array
    {
        $patient = Patient::where('nik', $nik)->first();

        if (! $patient) {
            return [
                'status_code' => 404,
                'body' => ['error' => 'Pasien tidak ditemukan'],
            ];
        }

        return [
            'status_code' => 200,
            'body' => [
                'resourceType' => 'Bundle',
                'entry' => [
                    [
                        'resource' => $this->buildPatientResourceFromModel($patient),
                    ],
                ],
            ],
        ];
    }

    protected function buildPatientResourceFromModel(Patient $patient): array
    {
        $nameParts = array_values(array_filter(explode(' ', $patient->name)));
        $family = array_pop($nameParts) ?: '';
        $given = $nameParts ?: [$patient->name];

        return [
            'resourceType' => 'Patient',
            'id' => $patient->medical_record_number,
            'identifier' => $this->buildPatientIdentifiers($patient),
            'name' => [
                [
                    'family' => $family,
                    'given' => $given,
                ],
            ],
            'gender' => $this->mapGender($patient->gender),
            'birthDate' => optional($patient->birth_date)->toDateString(),
            'address' => $patient->address ? [['text' => $patient->address]] : [],
            'telecom' => $this->buildTelecom($patient),
        ];
    }

    protected function buildPatientIdentifiers(Patient $patient): array
    {
        $identifiers = [];

        if ($patient->nik) {
            $identifiers[] = [
                'system' => 'http://rs.example.org/nik',
                'value' => $patient->nik,
            ];
        }

        if ($patient->medical_record_number) {
            $identifiers[] = [
                'system' => 'http://rs.example.org/mrn',
                'value' => $patient->medical_record_number,
            ];
        }

        return $identifiers;
    }

    protected function buildTelecom(Patient $patient): array
    {
        $telecom = [];

        if ($patient->phone) {
            $telecom[] = ['system' => 'phone', 'value' => $patient->phone];
        }

        if ($patient->email) {
            $telecom[] = ['system' => 'email', 'value' => $patient->email];
        }

        return $telecom;
    }

    protected function mapGender(?string $gender): string
    {
        return match ($gender) {
            'L' => 'male',
            'P' => 'female',
            default => 'unknown',
        };
    }
}

