<?php
require_once __DIR__ . "/session.php";
start_lab_session();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$pageTitle = "C5: Dashboard";
include __DIR__ . "/header.php";
?>
<h2>Dashboard</h2>
<p>Welcome, <?= htmlspecialchars($_SESSION["user_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
<p><a href="logout.php">Logout</a></p>
<?php include __DIR__ . "/footer.php"; ?>
