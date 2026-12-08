<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/db.php";
$queryInput = $_GET["q"] ?? "";
$q = is_string($queryInput) ? trim($queryInput) : "";
if ($q === "") {
    $statement = $pdo->query("SELECT * FROM patients ORDER BY full_name ASC");
    $countStatement = $pdo->query("SELECT COUNT(*) FROM patients");
} else {
    $statement = $pdo->prepare("SELECT * FROM patients WHERE full_name LIKE ? ORDER BY full_name ASC");
    $statement->execute(["%" . $q . "%"]);
    $countStatement = $pdo->prepare("SELECT COUNT(*) FROM patients WHERE full_name LIKE ?");
    $countStatement->execute(["%" . $q . "%"]);
}
$patients = $statement->fetchAll();
$total = (int) $countStatement->fetchColumn();
$notice = take_flash();
$pageTitle = "Clinic Records | Patients";
require __DIR__ . "/header.php";
?>
<h2>Patients</h2>
<?php if ($notice !== ""): ?><p class="notice" role="status"><?= h($notice) ?></p><?php endif; ?>
<p><?= $total ?> <?= $total === 1 ? "patient" : "patients" ?></p>
<form method="get" action="list.php" class="panel">
    <label for="q">Search by name</label>
    <input id="q" name="q" value="<?= h($q) ?>">
    <button type="submit">Search</button>
    <?php if ($q !== ""): ?><a href="list.php">Clear search</a><?php endif; ?>
</form>
<p><a class="button" href="add.php">Add patient</a></p>
<table>
    <thead><tr><th>ID</th><th>Name</th><th>Phone</th><th>Gender</th><th>Date registered</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($patients as $patient): ?>
        <tr>
            <td><?= h($patient["patient_id"]) ?></td>
            <td><a href="view.php?id=<?= rawurlencode((string) $patient["patient_id"]) ?>"><?= h($patient["full_name"]) ?></a></td>
            <td><?= h($patient["phone"]) ?></td>
            <td><?= h($patient["gender"]) ?></td>
            <td><?= h($patient["registered"]) ?></td>
            <td class="actions">
                <a href="edit.php?id=<?= rawurlencode((string) $patient["patient_id"]) ?>">Edit</a>
                <?php if (($_SESSION["role"] ?? "") === "admin"): ?>
                    <form method="post" action="delete.php" data-confirm-delete>
                        <input type="hidden" name="id" value="<?= h($patient["patient_id"]) ?>">
                        <button type="submit">Delete</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$patients): ?><tr><td colspan="6">No patients found.</td></tr><?php endif; ?>
    </tbody>
</table>
<?php require __DIR__ . "/footer.php"; ?>
