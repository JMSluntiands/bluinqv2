<?php

declare(strict_types=1);

/**
 * MySQL (XAMPP default). Edit credentials as needed.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('BLUINQ_DB_HOST') ?: '127.0.0.1';
    $name = getenv('BLUINQ_DB_NAME') ?: 'bluinq';
    $user = getenv('BLUINQ_DB_USER') ?: 'root';
    $pass = getenv('BLUINQ_DB_PASS') ?: '';
    $charset = 'utf8mb4';

    $dsn = "mysql:host={$host};dbname={$name};charset={$charset}";

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $pdo = new PDO($dsn, $user, $pass, $options);

    return $pdo;
}
