<?php

$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

header('Content-Type: application/json');

if ($method === 'GET' && preg_match('#^/Peserta/([^/]+)#', $uri, $matches)) {
    $noKartu = $matches[1];
    $tgl = $_GET['tglPelayanan'] ?? date('Y-m-d');

    echo json_encode([
        'metaData' => [
            'code' => 200,
            'message' => 'Peserta ditemukan',
        ],
        'response' => [
            'peserta' => [
                'noKartu' => $noKartu,
                'nama' => 'Pasien Dummy',
                'tglPelayanan' => $tgl,
            ],
        ],
    ]);
    exit;
}

if ($method === 'POST' && $uri === '/Klaim') {
    echo json_encode([
        'metaData' => [
            'code' => 200,
            'message' => 'Klaim diterima',
        ],
        'response' => [
            'klaimId' => 'KLAIM-'.time(),
        ],
    ]);
    exit;
}

if ($method === 'GET' && $uri === '/monitoring/klaim') {
    echo json_encode([
        'metaData' => [
            'code' => 200,
            'message' => 'Monitoring klaim',
        ],
        'response' => [
            'klaim' => [
                [
                    'klaimId' => 'KLAIM-001',
                    'tglKlaim' => date('Y-m-d'),
                    'status' => 'Selesai',
                ],
            ],
        ],
    ]);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Tidak ditemukan']);

