<?php

$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

header('Content-Type: application/json');

if ($method === 'GET' && $uri === '/referral-masuk') {
    echo json_encode([
        'metaData' => [
            'code' => 200,
            'message' => 'Referral masuk tersedia',
        ],
        'response' => [
            'referrals' => [
                [
                    'referralId' => 'REF-001',
                    'patientName' => 'Surat Pemula',
                    'status' => 'New',
                ],
            ],
        ],
    ]);
    exit;
}

if ($method === 'POST' && $uri === '/referral-keluar') {
    echo json_encode([
        'metaData' => [
            'code' => 200,
            'message' => 'Referral keluar disimpan',
        ],
        'response' => [
            'referralId' => 'REF-'.time(),
        ],
    ]);
    exit;
}

if ($method === 'PUT' && preg_match('#^/referral/([^/]+)/status#', $uri, $matches)) {
    $referralId = $matches[1];

    echo json_encode([
        'metaData' => [
            'code' => 200,
            'message' => "Status referral {$referralId} diperbarui",
        ],
        'response' => [
            'referralId' => $referralId,
        ],
    ]);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Tidak ditemukan']);

