<?php
require __DIR__ . "/auth.php";
$pageTitle = "Clinic Records | Dashboard";
require __DIR__ . "/header.php";
?>
<h2>Welcome, <?= h($_SESSION["user_name"]) ?></h2>
<p>Your role is <?= h($_SESSION["role"]) ?>.</p>
<p><a class="button" href="list.php">View patients</a></p>
<?php require __DIR__ . "/footer.php"; ?>
