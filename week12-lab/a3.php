<?php
$pageTitle = "A3: Grade function";
include __DIR__ . "/header.php";
require_once __DIR__ . "/grade.php";

$marks = [39, 40, 59, 70, 100];
?>
<h2>Grade results</h2>
<ul>
    <?php foreach ($marks as $mark): ?>
        <li><?= $mark ?>: <?= grade($mark) ?></li>
    <?php endforeach; ?>
</ul>
<?php include __DIR__ . "/footer.php"; ?>
