<?php
$pageTitle = "A4: Unit marks";
include __DIR__ . "/header.php";
require_once __DIR__ . "/grade.php";

$unitMarks = [
    "CSC 2130" => 72,
    "CSC 2110" => 58,
    "CSC 2120" => 64,
    "MAT 2101" => 49,
    "STA 2100" => 81
];
$total = 0;
?>
<h2>Unit marks</h2>
<table>
    <thead>
        <tr><th scope="col">Unit</th><th scope="col">Mark</th><th scope="col">Grade</th></tr>
    </thead>
    <tbody>
        <?php foreach ($unitMarks as $unit => $mark): ?>
            <?php $total += $mark; ?>
            <tr>
                <td><?= htmlspecialchars($unit, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></td>
                <td><?= $mark ?></td>
                <td><?= grade($mark) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<p>Average mark: <?= number_format(round($total / count($unitMarks), 1), 1) ?></p>
<?php include __DIR__ . "/footer.php"; ?>
