<?php
$hostHeader = $_SERVER['HTTP_HOST'] ?? '';
$isLocal = in_array($hostHeader, ['localhost', '127.0.0.1'])
    || strpos($hostHeader, 'localhost:') === 0
    || strpos($hostHeader, '127.0.0.1:') === 0
    || strpos($hostHeader, '192.168.') === 0
    || php_sapi_name() === 'cli-server';

if ($isLocal) {
    // Local MySQL (Zorin OS)
    $DB_HOST = '127.0.0.1';
    $DB_NAME = 'allautomation';
    $DB_USER = 'root';
    $DB_PASS = '';
} else {
    // InfinityFree Live
    $DB_HOST = 'sql204.infinityfree.com';
    $DB_NAME = 'if0_43681371_allautomation';
    $DB_USER = 'if0_43681371';
    $DB_PASS = 'Rohitkumar0614';
}

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die('DB Error: ' . $e->getMessage());
}
