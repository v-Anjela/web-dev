<?php
function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

function valid_date($value)
{
    $date = DateTime::createFromFormat("!Y-m-d", (string) $value);
    return $date !== false && $date->format("Y-m-d") === $value;
}

function set_flash($message)
{
    $_SESSION["flash_message"] = $message;
}

function take_flash()
{
    $message = $_SESSION["flash_message"] ?? "";
    unset($_SESSION["flash_message"]);
    return $message;
}

function patient_form_values($source)
{
    $values = [];
    foreach (["full_name", "phone", "gender", "date_of_birth", "registered"] as $field) {
        $value = $source[$field] ?? "";
        $values[$field] = is_string($value) ? trim($value) : "";
    }
    return $values;
}

function validate_patient($values)
{
    $errors = [];
    if (strlen($values["full_name"]) < 3 || strlen($values["full_name"]) > 100) {
        $errors["full_name"] = "Enter a name between 3 and 100 characters.";
    }
    if ($values["phone"] !== "" && !preg_match("/^0[17][09]{8}$/", $values["phone"])) {
        $errors["phone"] = "Enter a phone number matching 07/01 followed by eight 0s or 9s.";
    }
    if ($values["gender"] !== "" && strlen($values["gender"]) > 10) {
        $errors["gender"] = "Gender must be 10 characters or fewer.";
    }
    foreach (["date_of_birth" => "Date of birth", "registered" => "Registration date"] as $field => $label) {
        if ($values[$field] !== "" && !valid_date($values[$field])) {
            $errors[$field] = "Enter a valid " . strtolower($label) . ".";
        }
    }
    return $errors;
}

function require_admin()
{
    if (($_SESSION["role"] ?? "") !== "admin") {
        http_response_code(403);
        exit("Access denied");
    }
}
