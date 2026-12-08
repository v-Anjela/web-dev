<?php
$pageTitle = "A5: Times table";
include __DIR__ . "/header.php";
?>
<h2>7 times table</h2>
<ul>
    <?php for ($multiplier = 1; $multiplier <= 12; $multiplier++): ?>
        <li>7 × <?= $multiplier ?> = <?= 7 * $multiplier ?></li>
    <?php endfor; ?>
</ul>
<?php include __DIR__ . "/footer.php"; ?>
