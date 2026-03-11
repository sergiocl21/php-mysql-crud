<?php

$env = parse_ini_file(__DIR__ . '/.env');

$DB_HOST = $env['DB_HOST'];
$DB_NAME = $env['DB_NAME'];
$DB_USER = $env['DB_USER'];
$DB_PASS = $env['DB_PASS'];

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}