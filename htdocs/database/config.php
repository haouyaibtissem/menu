<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/private_config.php";

$serverName = $_SERVER['HTTP_HOST'] ?? 'localhost';

$isLocal = in_array(
    explode(':', $serverName)[0],
    ['localhost', '127.0.0.1'],
    true
);

$dbConfig = $isLocal ? $local : $production;

$conn = mysqli_connect(
    $dbConfig["host"],
    $dbConfig["user"],
    $dbConfig["pass"],
    $dbConfig["db"]
);

if (!$conn) {
    die("Database connection failed");
}

mysqli_set_charset($conn, "utf8mb4");

