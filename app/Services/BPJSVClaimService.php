<?php

namespace App\Services;

use RuntimeException;

class BPJSVClaimService extends GovernmentBridgeService
{
    protected bool $useMock;

    public function __construct()
    {
        $config = config('government-bridge.services.bpjs', []);
        $this->useMock = (bool) ($config['use_mock'] ?? env('BPJS_USE_MOCK', true));
        $baseUrl = $config['base_url'] ?? 'http://127.0.0.1:8001';

        parent::__construct(
            serviceName: 'bpjs_vclaim',
            baseUrl: $baseUrl,
            defaultHeaders: $this->useMock ? [] : $this->buildHeaders($config)
        );
    }

    public function searchPeserta(string $noKartu, string $tglPelayanan): array
    {
        if ($this->useMock) {
            return $this->mockSearchPeserta($noKartu, $tglPelayanan);
        }

        return $this->sendRequest('GET', "Peserta/{$noKartu}", [
            'query' => ['tglPelayanan' => $tglPelayanan],
        ]);
    }

    public function submitKlaim(array $payload): array
    {
        if ($this->useMock) {
            return $this->mockSubmitKlaim();
        }

        return $this->sendRequest('POST', 'Klaim', [
            'json' => $payload,
        ]);
    }

    public function monitoringKlaim(string $mulai, string $akhir): array
    {
        if ($this->useMock) {
            return $this->mockMonitoringKlaim($mulai, $akhir);
        }

        return $this->sendRequest('GET', 'monitoring/klaim', [
            'query' => [
                'tglMulai' => $mulai,
                'tglAkhir' => $akhir,
            ],
        ]);
    }

    protected function buildHeaders(array $config): array
    {
        $consumerKey = $config['consumer_key'] ?? null;
        $consumerSecret = $config['consumer_secret'] ?? null;
        $userKey = $config['user_key'] ?? null;

        if (! $consumerKey || ! $consumerSecret || ! $userKey) {
            throw new RuntimeException('Credential BPJS belum lengkap.');
        }

        $timestamp = now()->format('YmdHis');
        $signature = base64_encode(hash_hmac('sha256', "{$consumerKey}&{$timestamp}", $consumerSecret, true));

        return [
            'X-Cons-ID' => $consumerKey,
            'X-Timestamp' => $timestamp,
            'X-Signature' => $signature,
            'X-User-Key' => $userKey,
        ];
    }

    protected function mockSearchPeserta(string $noKartu, string $tglPelayanan): array
    {
        return $this->mockResponse([
            'metaData' => [
                'code' => 200,
                'message' => 'Peserta ditemukan (mock)',
            ],
            'response' => [
                'peserta' => [
                    'noKartu' => $noKartu,
                    'nama' => 'Pasien Mock BPJS',
                    'tglPelayanan' => $tglPelayanan,
                ],
            ],
        ]);
    }

    protected function mockSubmitKlaim(): array
    {
        return $this->mockResponse([
            'metaData' => [
                'code' => 200,
                'message' => 'Klaim diterima (mock)',
            ],
            'response' => [
                'klaimId' => 'MOCK-KLAIM-'.now()->timestamp,
            ],
        ]);
    }

    protected function mockMonitoringKlaim(string $mulai, string $akhir): array
    {
        return $this->mockResponse([
            'metaData' => [
                'code' => 200,
                'message' => 'Monitoring klaim (mock)',
            ],
            'response' => [
                'klaim' => [
                    [
                        'klaimId' => 'MOCK-KLAIM-001',
                        'tglKlaim' => $mulai,
                        'status' => 'Selesai',
                    ],
                    [
                        'klaimId' => 'MOCK-KLAIM-002',
                        'tglKlaim' => $akhir,
                        'status' => 'Proses',
                    ],
                ],
            ],
        ]);
    }

    private function mockResponse(array $body): array
    {
        return [
            'status_code' => 200,
            'body' => $body,
        ];
    }
}

