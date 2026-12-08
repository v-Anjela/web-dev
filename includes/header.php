<?php
require_once __DIR__ . "/session.php";
start_project_session();
$pageTitle = $pageTitle ?? "Event Booking Platform";
$pageHeading = $pageHeading ?? "Event Booking Platform";
$pageSubtitle = $pageSubtitle ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pageSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></title>
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . "/../css/style.css") ?>">
    <script src="js/script.js" defer></script>
</head>
<body>
    <header>
        <div class="header-container">
            <a href="index.php" class="logo-link">
                <img src="images/logo.svg" alt="Event Booking Platform Logo" class="logo">
            </a>
            <h1><?= htmlspecialchars($pageHeading, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></h1>
            <p><?= htmlspecialchars($pageSubtitle, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
        </div>

        <button class="menu-toggle" type="button" aria-expanded="false"
                aria-controls="site-navigation">Menu</button>

        <nav id="site-navigation" class="site-navigation" aria-label="Main navigation">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="data.php">Events Table</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="blog.php">Blog</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if (isset($_SESSION["user_id"])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="bookings.php">Bookings</a></li>
                    <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
                        <li><a href="add-user.php">Add user</a></li>
                        <li><a href="add-event.php">Add event</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Log out</a></li>
                <?php else: ?>
                    <li><a href="login.php">Log in</a></li>
                <?php endif; ?>
                <li><button class="theme-toggle" type="button">Dark theme</button></li>
            </ul>
        </nav>
    </header>
