<?php
$dbHost = getenv("WEEK13_DB_HOST") ?: "localhost";
$dbName = getenv("WEEK13_DB_NAME") ?: "clinic_db";
$dbUser = getenv("WEEK13_DB_USER") ?: "root";
$dbPassword = getenv("WEEK13_DB_PASS");
if ($dbPassword === false) {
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
    http_response_code(500);
    exit("Database connection failed");
}
