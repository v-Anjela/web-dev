<?php
require __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/functions.php";
$idInput = $_SERVER["REQUEST_METHOD"] === "POST" ? ($_POST["id"] ?? "") : ($_GET["id"] ?? "");
$id = is_string($idInput) && ctype_digit($idInput) ? (int) $idInput : 0;
$booking = null;
$events = [];
$pageError = "";
$errors = [];
$values = [
    "full_name" => "", "email" => "", "phone" => "", "event_name" => "",
    "ticket_type" => "", "ticket_count" => "1", "booking_date" => "",
    "booking_notes" => "", "booking_consent" => true
];

try {
    require __DIR__ . "/includes/db.php";
    $events = $pdo->query("SELECT event_id, event_name FROM events ORDER BY event_name")->fetchAll();
    $find = $pdo->prepare("SELECT * FROM bookings WHERE booking_id = ?");
    $find->execute([$id]);
    $booking = $find->fetch();
} catch (PDOException $exception) {
    $pageError = "Booking details are temporarily unavailable.";
}

if ($booking) {
    foreach ($values as $field => $default) {
        if ($field !== "booking_consent") {
            $values[$field] = (string) $booking[$field];
        }
    }
}

if ($booking && $pageError === "" && $_SERVER["REQUEST_METHOD"] === "POST") {
    $values = project_booking_values($_POST);
    $values["booking_consent"] = true;
    $errors = project_validate_booking($values);
    if (!$errors) {
        try {
            $update = $pdo->prepare(
                "UPDATE bookings SET full_name = ?, email = ?, phone = ?, event_id = ?, " .
                "ticket_type = ?, ticket_count = ?, booking_date = ?, booking_notes = ? " .
                "WHERE booking_id = ?"
            );
            $update->execute([
                $values["full_name"], $values["email"], $values["phone"], $values["event_name"],
                $values["ticket_type"], (int) $values["ticket_count"], $values["booking_date"],
                $values["booking_notes"], $id
            ]);
            header("Location: booking.php?id=" . $id);
            exit;
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $errors["form"] = "The booking could not be updated.";
        }
    }
}

$pageTitle = "Event Booking Platform | Edit Booking";
$pageHeading = "Edit Booking";
$pageSubtitle = "Update the booking details.";
require __DIR__ . "/includes/header.php";
?>
<main>
    <section class="content-section">
        <h2>Edit booking</h2>
        <?php if ($pageError !== ""): ?><p class="field-error" role="alert"><?= project_h($pageError) ?></p>
        <?php elseif (!$booking): ?><p>Booking not found.</p>
        <?php else: ?>
            <?php if ($errors): ?><ul class="field-error" role="alert"><?php foreach ($errors as $error): ?><li><?= project_h($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
            <form class="project-form" method="post" action="edit-booking.php">
                <input type="hidden" name="id" value="<?= project_h($id) ?>">
                <div class="form-group"><label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="80" value="<?= project_h($values["full_name"]) ?>" required></div>
                <div class="form-group"><label for="email">Email</label><input id="email" name="email" type="email" maxlength="150" value="<?= project_h($values["email"]) ?>" required></div>
                <div class="form-group"><label for="phone">Phone</label><input id="phone" name="phone" type="tel" value="<?= project_h($values["phone"]) ?>" required></div>
                <div class="form-group">
                    <label for="event_name">Event</label>
                    <select id="event_name" name="event_name" required>
                        <option value="">Choose an event</option>
                        <?php foreach ($events as $event): ?>
                            <option value="<?= project_h($event["event_id"]) ?>" <?= $values["event_name"] === $event["event_id"] ? "selected" : "" ?>><?= project_h($event["event_name"]) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label for="ticket_type">Ticket type</label><select id="ticket_type" name="ticket_type" required><option value="regular" <?= $values["ticket_type"] === "regular" ? "selected" : "" ?>>Regular</option><option value="vip" <?= $values["ticket_type"] === "vip" ? "selected" : "" ?>>VIP</option></select></div>
                <div class="form-group"><label for="ticket_count">Ticket quantity</label><input id="ticket_count" name="ticket_count" type="number" min="1" max="10" value="<?= project_h($values["ticket_count"]) ?>" required></div>
                <div class="form-group"><label for="booking_date">Booking date</label><input id="booking_date" name="booking_date" type="date" value="<?= project_h($values["booking_date"]) ?>" required></div>
                <div class="form-group"><label for="booking_notes">Notes</label><textarea id="booking_notes" name="booking_notes" maxlength="500"><?= project_h($values["booking_notes"]) ?></textarea></div>
                <button class="btn form-button" type="submit">Save changes</button>
            </form>
        <?php endif; ?>
        <p><a href="bookings.php">Back to bookings</a></p>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
