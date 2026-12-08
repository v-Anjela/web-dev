<?php
require_once __DIR__ . "/session.php";
start_lab_session();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (($_SESSION["role"] ?? "") !== "admin") {
    http_response_code(403);
    $pageTitle = "Access denied";
    include __DIR__ . "/header.php";
    ?>
    <h2>Access denied</h2>
    <?php
    include __DIR__ . "/footer.php";
    exit;
}

$pageTitle = "Admin";
include __DIR__ . "/header.php";
?>
<h2>Admin page</h2>
<p>Welcome, <?= htmlspecialchars($_SESSION["user_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>.</p>
<p><a href="logout.php">Logout</a></p>
<?php include __DIR__ . "/footer.php"; ?>
