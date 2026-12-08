<?php
require __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/functions.php";
$pageError = "";
$bookings = [];
$flash = project_take_flash();
try {
    require __DIR__ . "/includes/db.php";
    $statement = $pdo->query(
        "SELECT b.booking_id, b.full_name, b.email, b.phone, b.event_id, e.event_name, " .
        "b.ticket_type, b.ticket_count, b.booking_date FROM bookings b " .
        "JOIN events e ON e.event_id = b.event_id ORDER BY b.created_at DESC, b.booking_id DESC"
    );
    $bookings = $statement->fetchAll();
} catch (PDOException $exception) {
    $pageError = "Bookings are temporarily unavailable.";
}
$pageTitle = "Event Booking Platform | Bookings";
$pageHeading = "Booking Management";
$pageSubtitle = "Review and manage submitted bookings.";
require __DIR__ . "/includes/header.php";
?>
<main>
    <section class="content-section">
        <h2>Bookings</h2>
        <?php if ($flash !== ""): ?><p role="status"><?= project_h($flash) ?></p><?php endif; ?>
        <?php if ($pageError !== ""): ?><p class="field-error" role="alert"><?= project_h($pageError) ?></p><?php else: ?>
            <p><?= count($bookings) ?> <?= count($bookings) === 1 ? "booking" : "bookings" ?></p>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>ID</th><th>Name</th><th>Event</th><th>Date</th><th>Tickets</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?= project_h($booking["booking_id"]) ?></td>
                            <td><a href="booking.php?id=<?= rawurlencode((string) $booking["booking_id"]) ?>"><?= project_h($booking["full_name"]) ?></a></td>
                            <td><?= project_h($booking["event_name"]) ?></td>
                            <td><?= project_h($booking["booking_date"]) ?></td>
                            <td><?= project_h($booking["ticket_count"]) ?> (<?= project_h($booking["ticket_type"]) ?>)</td>
                            <td class="booking-actions">
                                <a href="booking.php?id=<?= rawurlencode((string) $booking["booking_id"]) ?>">View</a>
                                <a href="edit-booking.php?id=<?= rawurlencode((string) $booking["booking_id"]) ?>">Edit</a>
                                <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
                                    <form method="post" action="delete-booking.php" data-confirm-delete>
                                        <input type="hidden" name="id" value="<?= project_h($booking["booking_id"]) ?>">
                                        <button type="submit">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$bookings): ?><tr><td colspan="6">No bookings have been submitted.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
