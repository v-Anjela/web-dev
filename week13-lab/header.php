<?php
require_once __DIR__ . "/helpers.php";
$pageTitle = $pageTitle ?? "Week 13 Clinic Records";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Clinic Records</h1>
    <nav aria-label="Main navigation">
        <?php if (isset($_SESSION["user_id"])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="list.php">Patients</a>
            <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
                <a href="add_user.php">Add staff</a>
            <?php endif; ?>
            <a href="logout.php">Log out</a>
        <?php else: ?>
            <a href="login.php">Log in</a>
        <?php endif; ?>
    </nav>
</header>
<main>
