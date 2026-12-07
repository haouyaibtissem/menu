
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$serverName = $_SERVER['HTTP_HOST'] ?? 'localhost';

$isLocal = in_array(
    explode(':', $serverName)[0],
    ['localhost', '127.0.0.1'],
    true
);

if ($isLocal) {

    require_once __DIR__ . "/private_config.php";

    $dbConfig = $local;

} else {

    $databaseUrl = getenv('DATABASE_URL');

    if (!$databaseUrl) {
        die("Database configuration is missing.");
    }

    $db = parse_url($databaseUrl);

    if (!$db || empty($db['host']) || empty($db['user']) || !isset($db['pass']) || empty($db['path'])) {
        die("Invalid database configuration.");
    }

    $dbConfig = [
        "host" => $db['host'],
        "user" => rawurldecode($db['user']),
        "pass" => rawurldecode($db['pass']),
        "db"   => ltrim($db['path'], '/'),
        "port" => $db['port'] ?? 3306
    ];

    $apiKey = getenv('ESP32_API_KEY');

    if (!$apiKey) {
        die("API configuration is missing.");
    }

    if (!defined('ESP32_API_KEY')) {
        define('ESP32_API_KEY', $apiKey);
    }
}

$conn = mysqli_connect(
    $dbConfig["host"],
    $dbConfig["user"],
    $dbConfig["pass"],
    $dbConfig["db"],
    $dbConfig["port"] ?? 3306
);

if (!$conn) {
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");
