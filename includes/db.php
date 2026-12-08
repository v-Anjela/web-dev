<?php
$localConfigPath = __DIR__ . "/db.local.php";
$localConfig = is_file($localConfigPath) ? require $localConfigPath : [];
if (!is_array($localConfig)) {
    $localConfig = [];
}

$dbHost = $localConfig["host"] ?? getenv("EVENT_DB_HOST") ?: "localhost";
$dbName = $localConfig["name"] ?? getenv("EVENT_DB_NAME") ?: "event_booking_db";
$dbUser = $localConfig["user"] ?? getenv("EVENT_DB_USER") ?: "root";
$dbPassword = $localConfig["password"] ?? getenv("EVENT_DB_PASS");
if ($dbPassword === false || $dbPassword === null) {
    $dbPassword = "";
}

$dsn = "mysql:host=" . $dbHost . ";dbname=" . $dbName . ";charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $dbUser, $dbPassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    throw $exception;
}
