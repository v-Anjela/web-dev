<?php
require_once __DIR__ . "/session.php";
start_lab_session();
$_SESSION["visits"] = ($_SESSION["visits"] ?? 0) + 1;
$visits = $_SESSION["visits"];
$pageTitle = "C1: Visit counter";
include __DIR__ . "/header.php";
?>
<h2>Visit counter</h2>
<p>You have opened this page <?= (int) $visits ?> times</p>
<?php include __DIR__ . "/footer.php"; ?>
