<?php
require __DIR__ . "/auth.php";
require_admin();
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("Method not allowed");
}
require __DIR__ . "/db.php";
$idInput = $_POST["id"] ?? "";
$id = is_string($idInput) && ctype_digit($idInput) ? (int) $idInput : 0;
if ($id < 1) {
    set_flash("Patient not found.");
    header("Location: list.php");
    exit;
}
$statement = $pdo->prepare("DELETE FROM patients WHERE patient_id = ?");
try {
    $statement->execute([$id]);
    set_flash($statement->rowCount() > 0 ? "Patient deleted." : "Patient not found.");
} catch (PDOException $exception) {
    if ($exception->getCode() === "23000") {
        set_flash("This patient has visits and cannot be deleted until those visits are handled.");
    } else {
        error_log($exception->getMessage());
        set_flash("The patient could not be deleted.");
    }
}
header("Location: list.php");
exit;
