<?php
$pageTitle = "B1: Search";
$submittedQuery = $_GET["q"] ?? "";
$query = is_string($submittedQuery) ? trim($submittedQuery) : "";
include __DIR__ . "/header.php";
?>
<h2>Search</h2>
<form action="search.php" method="get">
    <label for="q">Search terms</label>
    <input id="q" name="q" type="text" value="<?= htmlspecialchars($query, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>">
    <button type="submit">Search</button>
</form>
<?php if (array_key_exists("q", $_GET)): ?>
    <p>You searched for: <?= htmlspecialchars($query, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
<?php endif; ?>
<?php include __DIR__ . "/footer.php"; ?>
