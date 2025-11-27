<?php

return [
    'timeout' => env('GOVERNMENT_BRIDGE_TIMEOUT', 30),
    'retry_attempts' => env('GOVERNMENT_BRIDGE_RETRY_ATTEMPTS', 3),
    'retry_delay' => env('GOVERNMENT_BRIDGE_RETRY_DELAY', 500),
    'cache_ttl' => env('GOVERNMENT_BRIDGE_CACHE_TTL', 3600),

    'services' => [
        'bpjs' => [
            'base_url' => env('BPJS_BASE_URL'),
            'consumer_key' => env('BPJS_CONSUMER_KEY'),
            'consumer_secret' => env('BPJS_CONSUMER_SECRET'),
            'user_key' => env('BPJS_USER_KEY'),
            'use_mock' => env('BPJS_USE_MOCK', true),
        ],

        'sisrute' => [
            'base_url' => env('SISRUTE_BASE_URL'),
            'api_key' => env('SISRUTE_API_KEY'),
            'secret_key' => env('SISRUTE_SECRET_KEY'),
            'use_mock' => env('SISRUTE_USE_MOCK', true),
        ],

        'satusehat' => [
            'base_url' => env('SATUSEHAT_BASE_URL'),
            'client_id' => env('SATUSEHAT_CLIENT_ID'),
            'client_secret' => env('SATUSEHAT_CLIENT_SECRET'),
            'organization_id' => env('SATUSEHAT_ORGANIZATION_ID'),
            'token_endpoint' => env('SATUSEHAT_TOKEN_ENDPOINT', 'oauth/token'),
            'use_mock' => env('SATUSEHAT_USE_MOCK', true),
        ],
    ],
];

