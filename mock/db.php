<?php

/**
 * Simple loader for a subset of .env key/value pairs.
 */
function loadEnv(string $path): array
{
    if (! file_exists($path)) {
        throw new RuntimeException(".env file not found at {$path}");
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $vars = [];

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        [$key, $value] = array_map('trim', explode('=', $line, 2) + [1 => null]);
        $vars[$key] = $value;
    }

    return $vars;
}

function dbConnection(): PDO
{
    $env = loadEnv(__DIR__.'/../.env');

    $host = $env['MYSQL_HOST'] ?? '127.0.0.1';
    $db = $env['MYSQL_DATABASE'] ?? 'rspemerintah';
    $user = $env['MYSQL_USERNAME'] ?? 'root';
    $pass = $env['MYSQL_PASSWORD'] ?? '';
    $charset = 'utf8mb4';

    $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

    return new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

