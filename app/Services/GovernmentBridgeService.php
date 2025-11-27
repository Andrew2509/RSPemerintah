<?php

namespace App\Services;

use App\Models\BridgeLog;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

abstract class GovernmentBridgeService
{
    protected string $serviceName;
    protected string $baseUrl;
    protected array $defaultHeaders;
    protected int $timeout;
    protected int $retryAttempts;
    protected int $retryDelay;

    public function __construct(string $serviceName, string $baseUrl, array $defaultHeaders = [])
    {
        if (empty($baseUrl)) {
            throw new RuntimeException("Base URL untuk layanan {$serviceName} belum dikonfigurasi.");
        }

        $this->serviceName = $serviceName;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeout = config('government-bridge.timeout', 30);
        $this->retryAttempts = config('government-bridge.retry_attempts', 3);
        $this->retryDelay = config('government-bridge.retry_delay', 500);
        $this->defaultHeaders = $defaultHeaders;
    }

    protected function sendRequest(string $method, string $endpoint, array $options = []): array
    {
        $method = strtoupper($method);
        $url = $this->buildUrl($endpoint);
        $request = $this->prepareRequest($options);
        $requestPayload = $this->payloadForLogging($method, $options);

        try {
            $response = $this->dispatchRequest($request, $method, $url, $options);
        } catch (RequestException $exception) {
            $response = $exception->response;
            $status = $response?->status() ?? 500;
            $body = $response ? $this->extractBody($response) : $exception->getMessage();
            $this->storeLog($method, $url, $requestPayload, $status, $body);

            return [
                'status_code' => $status,
                'error' => $exception->getMessage(),
                'body' => $body,
            ];
        }

        $status = $response->status();
        $body = $this->extractBody($response);
        $this->storeLog($method, $url, $requestPayload, $status, $body);

        return [
            'status_code' => $status,
            'body' => $body,
            'headers' => $response->headers(),
        ];
    }

    protected function dispatchRequest(PendingRequest $request, string $method, string $url, array $options): Response
    {
        $payload = $this->extractPayload($options);

        return match ($method) {
            'GET' => $request->get($url, $options['query'] ?? []),
            'POST' => $request->post($url, $payload),
            'PUT' => $request->put($url, $payload),
            'PATCH' => $request->patch($url, $payload),
            'DELETE' => $request->delete($url, $payload),
            default => throw new RuntimeException("Metode HTTP {$method} tidak didukung."),
        };
    }

    protected function prepareRequest(array $options): PendingRequest
    {
        $headers = array_filter(array_merge([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ], $this->defaultHeaders, $options['headers'] ?? []));

        $pending = Http::withHeaders($headers)
            ->timeout($options['timeout'] ?? $this->timeout)
            ->retry(
                $options['retry_attempts'] ?? $this->retryAttempts,
                $options['retry_delay'] ?? $this->retryDelay,
                $options['retry_condition'] ?? null,
                $options['retry_throw'] ?? true
            );

        if (! empty($options['as_form'])) {
            $pending = $pending->asForm();
        }

        return $pending;
    }

    protected function buildUrl(string $endpoint): string
    {
        return $this->baseUrl.'/'.ltrim($endpoint, '/');
    }

    protected function extractPayload(array $options): array
    {
        return $options['json'] ?? $options['form_params'] ?? [];
    }

    protected function payloadForLogging(string $method, array $options): array|string|null
    {
        if ($method === 'GET') {
            return $options['query'] ?? null;
        }

        return $options['json'] ?? $options['form_params'] ?? null;
    }

    protected function extractBody(Response $response): array|string|null
    {
        return $response->json() ?? $response->body();
    }

    protected function storeLog(string $method, string $url, array|string|null $payload, int $status, array|string|null $body): void
    {
        BridgeLog::create([
            'service_name' => $this->serviceName,
            'method' => $method,
            'url' => $url,
            'request_data' => $this->serialize($payload),
            'status_code' => $status,
            'response' => $this->serialize($body),
        ]);
    }

    protected function serialize(array|string|null $value): ?string
    {
        if (is_null($value)) {
            return null;
        }

        return is_string($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE);
    }
}

