<?php
require __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/functions.php";
project_require_admin();
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("Method not allowed");
}

$idInput = $_POST["id"] ?? "";
$id = is_string($idInput) && ctype_digit($idInput) ? (int) $idInput : 0;
try {
    require __DIR__ . "/includes/db.php";
    if ($id < 1) {
        project_set_flash("Booking not found.");
    } else {
        $statement = $pdo->prepare("DELETE FROM bookings WHERE booking_id = ?");
        $statement->execute([$id]);
        project_set_flash($statement->rowCount() > 0 ? "Booking deleted." : "Booking not found.");
    }
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    project_set_flash("The booking could not be deleted.");
}
header("Location: bookings.php");
exit;
