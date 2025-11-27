<?php

require_once __DIR__.'/../db.php';

$pdo = dbConnection();
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

header('Content-Type: application/json');

if ($uri === '/oauth/token' && $method === 'POST') {
    echo json_encode([
        'access_token' => 'dummy-token',
        'token_type' => 'Bearer',
        'expires_in' => 3600,
    ]);
    return;
}

if (str_starts_with($uri, '/Patient') && $method === 'GET') {
    $filters = [];
    $params = [];

    if ($nik = trim($_GET['nik'] ?? '')) {
        $filters[] = 'nik = :nik';
        $params[':nik'] = $nik;
    }

    if ($mrn = trim($_GET['medical_record_number'] ?? '')) {
        $filters[] = 'medical_record_number = :mrn';
        $params[':mrn'] = $mrn;
    }

    $sql = 'SELECT * FROM patients';

    if ($filters) {
        $sql .= ' WHERE '.implode(' AND ', $filters);
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($patients)) {
        if ($filters) {
            http_response_code(404);
            echo json_encode(['error' => 'Pasien tidak ditemukan']);
            return;
        }

        echo json_encode([
            'resourceType' => 'Bundle',
            'entry' => [],
        ]);
        return;
    }

    $bundle = [
        'resourceType' => 'Bundle',
        'entry' => array_map(function (array $patient) {
            return [
                'resource' => buildPatientResource($patient),
            ];
        }, $patients),
    ];

    echo json_encode($bundle, JSON_UNESCAPED_UNICODE);
    return;
}

http_response_code(404);
echo json_encode(['error' => 'Not found']);

/**
 * @return array
 */
function buildPatientResource(array $patient): array
{
    $parts = array_values(array_filter(explode(' ', $patient['name'] ?? '')));
    $family = array_pop($parts) ?: '';
    $given = $parts ?: [$patient['name'] ?? ''];

    $telecom = [];

    if (! empty($patient['phone'])) {
        $telecom[] = ['system' => 'phone', 'value' => $patient['phone']];
    }

    if (! empty($patient['email'])) {
        $telecom[] = ['system' => 'email', 'value' => $patient['email']];
    }

    $identifier = [];

    if (! empty($patient['nik'])) {
        $identifier[] = [
            'system' => 'http://rs.example.org/nik',
            'value' => $patient['nik'],
        ];
    }

    if (! empty($patient['medical_record_number'])) {
        $identifier[] = [
            'system' => 'http://rs.example.org/mrn',
            'value' => $patient['medical_record_number'],
        ];
    }

    return [
        'resourceType' => 'Patient',
        'id' => $patient['medical_record_number'] ?? null,
        'identifier' => $identifier,
        'name' => [
            [
                'family' => $family,
                'given' => $given,
            ],
        ],
        'gender' => mapGender($patient['gender'] ?? ''),
        'birthDate' => $patient['birth_date'] ?? null,
        'address' => ! empty($patient['address']) ? [
            [
                'text' => $patient['address'],
            ],
        ] : [],
        'telecom' => $telecom,
        'governmentData' => $patient,
    ];
}

function mapGender(string $gender): string
{
    return match ($gender) {
        'L' => 'male',
        'P' => 'female',
        default => 'unknown',
    };
}

