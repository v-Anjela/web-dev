<?php
function project_h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

function project_require_admin()
{
    if (($_SESSION["role"] ?? "") !== "admin") {
        http_response_code(403);
        exit("Access denied");
    }
}

function project_set_flash($message)
{
    $_SESSION["project_flash"] = $message;
}

function project_take_flash()
{
    $message = $_SESSION["project_flash"] ?? "";
    unset($_SESSION["project_flash"]);
    return $message;
}

function project_valid_date($value)
{
    $date = DateTime::createFromFormat("!Y-m-d", (string) $value);
    return $date !== false && $date->format("Y-m-d") === $value;
}

function project_validate_booking($values)
{
    $errors = [];
    if (strlen($values["full_name"]) < 3 || strlen($values["full_name"]) > 80) {
        $errors["full_name"] = "Enter a full name between 3 and 80 characters.";
    }
    if (!filter_var($values["email"], FILTER_VALIDATE_EMAIL) || strlen($values["email"]) > 150) {
        $errors["email"] = "Enter a valid email address.";
    }
    if (!preg_match("/^[0-9+][0-9+ ()-]{7,29}$/", $values["phone"])) {
        $errors["phone"] = "Enter a valid phone number.";
    }
    if (!preg_match("/^EV[0-9]{3}$/", $values["event_name"])) {
        $errors["event_name"] = "Choose an available event.";
    }
    if (!in_array($values["ticket_type"], ["regular", "vip"], true)) {
        $errors["ticket_type"] = "Choose a ticket type.";
    }
    $ticketCount = filter_var($values["ticket_count"], FILTER_VALIDATE_INT);
    if ($ticketCount === false || $ticketCount < 1 || $ticketCount > 10) {
        $errors["ticket_count"] = "Choose between 1 and 10 tickets.";
    }
    if (!project_valid_date($values["booking_date"])) {
        $errors["booking_date"] = "Choose a valid booking date.";
    }
    if (strlen($values["booking_notes"]) > 500) {
        $errors["booking_notes"] = "Additional notes must be 500 characters or fewer.";
    }
    if (!$values["booking_consent"]) {
        $errors["booking_consent"] = "Confirm that the booking details are correct.";
    }
    return $errors;
}

function project_booking_values($source)
{
    $values = [
        "full_name" => "",
        "email" => "",
        "phone" => "",
        "event_name" => "",
        "ticket_type" => "",
        "ticket_count" => "1",
        "booking_date" => "",
        "booking_notes" => "",
        "booking_consent" => false
    ];
    foreach ($values as $field => $default) {
        $posted = $source[$field] ?? $default;
        if ($field === "booking_consent") {
            $values[$field] = $posted === "on";
        } else {
            $values[$field] = is_string($posted) ? trim($posted) : (string) $default;
        }
    }
    return $values;
}
