<?php
require __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/functions.php";

$pageTitle = "Event Booking Platform | Dashboard";
$pageHeading = "Account Dashboard";
$pageSubtitle = "Manage your event booking records.";
require __DIR__ . "/includes/header.php";
?>
<main>
    <section class="content-section">
        <h2>Welcome, <?= project_h($_SESSION["user_name"]) ?></h2>
        <p>Signed in as <?= project_h($_SESSION["role"]) ?>.</p>
        <p><a class="btn" href="bookings.php">Manage bookings</a></p>
        <p><a class="btn" href="contact.php">Submit a booking</a></p>
        <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
            <p><a class="btn" href="add-event.php">Publish an event</a></p>
            <p><a href="add-user.php">Add a user account</a></p>
        <?php endif; ?>
        <p><a href="logout.php">Log out</a></p>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
