<?php
require __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/functions.php";
$idInput = $_GET["id"] ?? "";
$id = is_string($idInput) && ctype_digit($idInput) ? (int) $idInput : 0;
$booking = null;
$pageError = "";
try {
    require __DIR__ . "/includes/db.php";
    $statement = $pdo->prepare(
        "SELECT b.*, e.event_name, e.ticket_price FROM bookings b " .
        "JOIN events e ON e.event_id = b.event_id WHERE b.booking_id = ?"
    );
    $statement->execute([$id]);
    $booking = $statement->fetch();
} catch (PDOException $exception) {
    $pageError = "Booking details are temporarily unavailable.";
}
$pageTitle = "Event Booking Platform | Booking";
$pageHeading = "Booking Details";
$pageSubtitle = "View submitted booking information.";
require __DIR__ . "/includes/header.php";
?>
<main>
    <section class="content-section">
        <h2>Booking details</h2>
        <?php if ($pageError !== ""): ?><p class="field-error" role="alert"><?= project_h($pageError) ?></p>
        <?php elseif (!$booking): ?><p>Booking not found.</p>
        <?php else: ?>
            <dl class="booking-details">
                <dt>Booking ID</dt><dd><?= project_h($booking["booking_id"]) ?></dd>
                <dt>Name</dt><dd><?= project_h($booking["full_name"]) ?></dd>
                <dt>Email</dt><dd><?= project_h($booking["email"]) ?></dd>
                <dt>Phone</dt><dd><?= project_h($booking["phone"]) ?></dd>
                <dt>Event</dt><dd><?= project_h($booking["event_name"]) ?></dd>
                <dt>Ticket type</dt><dd><?= project_h($booking["ticket_type"]) ?></dd>
                <dt>Ticket quantity</dt><dd><?= project_h($booking["ticket_count"]) ?></dd>
                <dt>Booking date</dt><dd><?= project_h($booking["booking_date"]) ?></dd>
                <dt>Notes</dt><dd><?= nl2br(project_h($booking["booking_notes"])) ?></dd>
            </dl>
            <p><a class="btn" href="edit-booking.php?id=<?= project_h($booking["booking_id"]) ?>">Edit booking</a></p>
        <?php endif; ?>
        <p><a href="bookings.php">Back to bookings</a></p>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
