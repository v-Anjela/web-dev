<?php
require_once __DIR__ . "/includes/session.php";
start_project_session();
require_once __DIR__ . "/includes/functions.php";

$availableEvents = [];
$availableEventsById = [];
$eventLoadError = "";
try {
    require __DIR__ . "/includes/db.php";
    $eventStatement = $pdo->query(
        "SELECT e.event_id AS id, e.event_name AS name, e.ticket_price AS price, " .
        "d.event_date AS date, d.is_published " .
        "FROM events e JOIN event_details d ON d.event_id = e.event_id " .
        "WHERE d.is_published = 1 ORDER BY d.event_date ASC, e.event_id ASC"
    );
    $availableEvents = $eventStatement->fetchAll();
    foreach ($availableEvents as $event) {
        $availableEventsById[$event["id"]] = $event;
    }
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    $eventLoadError = "The event list is temporarily unavailable.";
}

$bookingValues = [
    "full_name" => "",
    "email" => "",
    "phone" => "",
    "event_name" => "",
    "ticket_type" => "",
    "ticket_count" => "1",
    "booking_date" => "",
    "booking_notes" => ""
];
$bookingErrors = [];
$bookingConfirmation = null;
$allowedTicketTypes = ["regular", "vip"];
$preselectedEvent = $_GET["event"] ?? "";
if (is_string($preselectedEvent) && isset($availableEventsById[$preselectedEvent])) {
    $bookingValues["event_name"] = $preselectedEvent;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $bookingValues["event_name"] = "";
    foreach ($bookingValues as $field => $defaultValue) {
        $postedValue = $_POST[$field] ?? $defaultValue;
        $bookingValues[$field] = is_string($postedValue) ? trim($postedValue) : "";
    }

    if (strlen($bookingValues["full_name"]) < 3 || strlen($bookingValues["full_name"]) > 80) {
        $bookingErrors["full_name"] = "Enter a full name between 3 and 80 characters.";
    }
    if (!filter_var($bookingValues["email"], FILTER_VALIDATE_EMAIL)) {
        $bookingErrors["email"] = "Enter a valid email address.";
    }
    if (!preg_match("/^[0-9+][0-9+ ()-]{7,19}$/", $bookingValues["phone"])) {
        $bookingErrors["phone"] = "Enter a valid phone number.";
    }
    if (!isset($availableEventsById[$bookingValues["event_name"]])) {
        $bookingErrors["event_name"] = "Choose an available event.";
    }
    if (!in_array($bookingValues["ticket_type"], $allowedTicketTypes, true)) {
        $bookingErrors["ticket_type"] = "Choose a ticket type.";
    }
    $ticketCount = filter_var($bookingValues["ticket_count"], FILTER_VALIDATE_INT);
    if ($ticketCount === false || $ticketCount < 1 || $ticketCount > 10) {
        $bookingErrors["ticket_count"] = "Choose between 1 and 10 tickets.";
    }
    $bookingDate = DateTime::createFromFormat("!Y-m-d", $bookingValues["booking_date"]);
    if (!$bookingDate || $bookingDate->format("Y-m-d") !== $bookingValues["booking_date"]) {
        $bookingErrors["booking_date"] = "Choose a valid booking date.";
    }
    if (strlen($bookingValues["booking_notes"]) > 500) {
        $bookingErrors["booking_notes"] = "Additional notes must be 500 characters or fewer.";
    }
    if (($_POST["booking_consent"] ?? "") !== "on") {
        $bookingErrors["booking_consent"] = "Confirm that the booking details are correct.";
    }

    if (!$bookingErrors) {
        try {
            $insert = $pdo->prepare(
                "INSERT INTO bookings " .
                "(full_name, email, phone, event_id, ticket_type, ticket_count, booking_date, booking_notes) " .
                "VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $insert->execute([
                $bookingValues["full_name"],
                $bookingValues["email"],
                $bookingValues["phone"],
                $bookingValues["event_name"],
                $bookingValues["ticket_type"],
                (int) $bookingValues["ticket_count"],
                $bookingValues["booking_date"],
                $bookingValues["booking_notes"]
            ]);
            $_SESSION["booking_confirmation"] = (int) $pdo->lastInsertId();
            header("Location: contact.php?submitted=1");
            exit;
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $bookingErrors["database"] = "Your booking could not be saved right now. Please try again later.";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "GET" && ($_GET["submitted"] ?? "") === "1") {
    $bookingConfirmation = $_SESSION["booking_confirmation"] ?? null;
    unset($_SESSION["booking_confirmation"]);
}

$pageTitle = "Event Booking Platform | Contact";
$pageHeading = "Contact Us";
$pageSubtitle = "We would love to hear from you.";
require __DIR__ . "/includes/header.php";
?>

<main>

        <section class="content-section">
            <h2>Get in Touch</h2>

            <p>
                If you have questions about our events or booking services,
                feel free to contact us.
            </p>

            <address>
                Event Booking Platform<br>
                Kibabii University<br>
                Bungoma, Kenya<br>

                Email:
                <a href="mailto:info@example.com">info@example.com</a><br>

                Phone:
                <a href="tel:+254791183109">+254 791183109</a>
            </address>
        </section>

        <section class="content-section">
            <h2>Useful Links</h2>

            <p>
                Visit
                <a href="https://www.kibu.ac.ke/" target="_blank" rel="noopener noreferrer">
                    Kibabii University Website
                </a>
                for more information.
            </p>

            <p>
                <a href="index.php">Return to Home Page</a>
            </p>
        </section>

        <section class="content-section">
            <h2>Book an Event</h2>
            <?php if ($eventLoadError !== ""): ?>
                <p class="field-error" role="alert"><?= htmlspecialchars($eventLoadError, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
            <?php endif; ?>

            <?php if (isset($bookingErrors["database"])): ?>
                <p class="field-error" role="alert"><?= htmlspecialchars($bookingErrors["database"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
            <?php endif; ?>

            <?php if (is_int($bookingConfirmation)): ?>
                <p id="booking-feedback" class="booking-estimate" role="status" aria-live="polite">
                    Your booking request was saved successfully. Reference number:
                    <strong><?= htmlspecialchars((string) $bookingConfirmation, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></strong>.
                    The event organizer will contact you to confirm the booking. This site does not process payments.
                </p>
            <?php endif; ?>

            <form id="booking-form" class="project-form" action="contact.php" method="post" novalidate>
                <div class="form-group">
                    <label for="full-name">Full name</label>
                    <input type="text" id="full-name" name="full_name"
                           value="<?= htmlspecialchars($bookingValues["full_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>"
                           placeholder="Enter your full name" autocomplete="name"
                           minlength="3" maxlength="80" aria-describedby="full-name-error"
                           aria-invalid="<?= isset($bookingErrors["full_name"]) ? "true" : "false" ?>" required>
                    <p class="field-error" id="full-name-error" role="alert"><?= htmlspecialchars($bookingErrors["full_name"] ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
                </div>

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($bookingValues["email"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>"
                           placeholder="name@example.com" autocomplete="email"
                           aria-describedby="email-error" aria-invalid="<?= isset($bookingErrors["email"]) ? "true" : "false" ?>" required>
                    <p class="field-error" id="email-error" role="alert"><?= htmlspecialchars($bookingErrors["email"] ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
                </div>

                <div class="form-group">
                    <label for="phone">Phone number</label>
                    <input type="tel" id="phone" name="phone"
                           value="<?= htmlspecialchars($bookingValues["phone"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>"
                           placeholder="+254 700 000 000" autocomplete="tel"
                           pattern="[0-9+][0-9+ ()-]{7,19}"
                           aria-describedby="phone-error" aria-invalid="<?= isset($bookingErrors["phone"]) ? "true" : "false" ?>" required>
                    <p class="field-error" id="phone-error" role="alert"><?= htmlspecialchars($bookingErrors["phone"] ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
                </div>

                <div class="form-group">
                    <label for="event-name">Event</label>
                    <select id="event-name" name="event_name"
                            aria-describedby="event-name-error" aria-invalid="<?= isset($bookingErrors["event_name"]) ? "true" : "false" ?>" required>
                        <option value="">Choose an event</option>
                        <?php foreach ($availableEvents as $event): ?>
                            <option value="<?= htmlspecialchars($event["id"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>"
                                    data-event-name="<?= htmlspecialchars($event["name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>"
                                    data-price="<?= htmlspecialchars($event["price"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>"
                                <?= $bookingValues["event_name"] === $event["id"] ? "selected" : "" ?>>
                                <?= htmlspecialchars($event["id"] . " - " . $event["name"] . " (" . date("d/m/Y", strtotime($event["date"])) . ")", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="field-error" id="event-name-error" role="alert"><?= htmlspecialchars($bookingErrors["event_name"] ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
                </div>

                <fieldset class="form-group" id="ticket-type-field"
                          aria-describedby="ticket-type-error" aria-invalid="<?= isset($bookingErrors["ticket_type"]) ? "true" : "false" ?>">
                    <legend>Ticket type</legend>
                    <label class="radio-option">
                        <input type="radio" name="ticket_type" value="regular" required <?= $bookingValues["ticket_type"] === "regular" ? "checked" : "" ?>>
                        Regular
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="ticket_type" value="vip" <?= $bookingValues["ticket_type"] === "vip" ? "checked" : "" ?>>
                        VIP
                    </label>
                    <p class="field-error" id="ticket-type-error" role="alert"><?= htmlspecialchars($bookingErrors["ticket_type"] ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
                </fieldset>

                <div class="form-group">
                    <label for="ticket-count">Number of tickets</label>
                    <input type="number" id="ticket-count" name="ticket_count"
                           min="1" max="10" value="<?= htmlspecialchars($bookingValues["ticket_count"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>"
                           aria-describedby="ticket-count-error" aria-invalid="<?= isset($bookingErrors["ticket_count"]) ? "true" : "false" ?>" required>
                    <p class="field-error" id="ticket-count-error" role="alert"><?= htmlspecialchars($bookingErrors["ticket_count"] ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
                </div>

                <p id="booking-estimate" class="booking-estimate" role="status" aria-live="polite">
                    Choose an event and ticket quantity to see an estimate.
                </p>

                <div class="form-group">
                    <label for="booking-date">Booking date</label>
                    <input type="date" id="booking-date" name="booking_date"
                           value="<?= htmlspecialchars($bookingValues["booking_date"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>"
                           aria-describedby="booking-date-error" aria-invalid="<?= isset($bookingErrors["booking_date"]) ? "true" : "false" ?>" required>
                    <p class="field-error" id="booking-date-error" role="alert"><?= htmlspecialchars($bookingErrors["booking_date"] ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
                </div>

                <div class="form-group">
                    <label for="booking-notes">Additional notes</label>
                    <textarea id="booking-notes" name="booking_notes"
                              rows="4" maxlength="500"
                              aria-describedby="booking-notes-error"
                              placeholder="Enter any special requests"><?= htmlspecialchars($bookingValues["booking_notes"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></textarea>
                    <p class="field-error" id="booking-notes-error" role="alert"><?= htmlspecialchars($bookingErrors["booking_notes"] ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
                </div>

                <div class="form-group">
                    <label class="checkbox-option" for="booking-consent">
                        <input type="checkbox" id="booking-consent" name="booking_consent" aria-describedby="booking-consent-error" aria-invalid="<?= isset($bookingErrors["booking_consent"]) ? "true" : "false" ?>" required <?= ($_POST["booking_consent"] ?? "") === "on" ? "checked" : "" ?>>
                        I confirm that the booking details are correct.
                    </label>
                    <p class="field-error" id="booking-consent-error" role="alert"><?= htmlspecialchars($bookingErrors["booking_consent"] ?? "", ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
                </div>

                <button type="submit" class="btn form-button" <?= !$availableEvents ? "disabled" : "" ?>>Submit Booking</button>
                <?php if (!is_int($bookingConfirmation)): ?>
                    <p id="booking-feedback" class="booking-estimate" role="status" aria-live="polite"></p>
                <?php endif; ?>
            </form>
        </section>

        <section class="map-section">
            <h2>Find Us on Google Maps</h2>

            <iframe
                src="https://www.google.com/maps?q=Kibabii+University&output=embed"
                width="600"
                height="450"
                title="Google Map showing Kibabii University"
                loading="lazy"
                allowfullscreen>
            </iframe>
        </section>

    </main>

<?php require __DIR__ . "/includes/footer.php"; ?>