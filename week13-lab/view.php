<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/db.php";
$idInput = $_GET["id"] ?? "";
$id = is_string($idInput) && ctype_digit($idInput) ? (int) $idInput : 0;
$statement = $pdo->prepare("SELECT * FROM patients WHERE patient_id = ?");
$statement->execute([$id]);
$patient = $statement->fetch();
$errors = [];
$visitDate = "";
$notes = "";

if ($patient && $_SERVER["REQUEST_METHOD"] === "POST") {
    $dateInput = $_POST["visit_date"] ?? "";
    $notesInput = $_POST["notes"] ?? "";
    $visitDate = is_string($dateInput) ? trim($dateInput) : "";
    $notes = is_string($notesInput) ? trim($notesInput) : "";
    if (!valid_date($visitDate)) {
        $errors[] = "Enter a valid visit date.";
    }
    if (strlen($notes) > 2000) {
        $errors[] = "Visit notes must be 2000 characters or fewer.";
    }
    if (!$errors) {
        $insertVisit = $pdo->prepare("INSERT INTO visits (patient_id, visit_date, notes) VALUES (?, ?, ?)");
        try {
            $insertVisit->execute([$id, $visitDate, $notes]);
            set_flash("Visit recorded.");
            header("Location: view.php?id=" . $id);
            exit;
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $errors[] = "The visit could not be recorded.";
        }
    }
}

$visits = [];
if ($patient) {
    $visitsStatement = $pdo->prepare("SELECT visit_id, visit_date, notes FROM visits WHERE patient_id = ? ORDER BY visit_date DESC, visit_id DESC");
    $visitsStatement->execute([$id]);
    $visits = $visitsStatement->fetchAll();
}
$notice = take_flash();
$pageTitle = "Clinic Records | Patient";
require __DIR__ . "/header.php";
?>
<h2>Patient details</h2>
<?php if (!$patient): ?>
    <p>Patient not found.</p>
<?php else: ?>
    <?php if ($notice !== ""): ?><p class="notice" role="status"><?= h($notice) ?></p><?php endif; ?>
    <?php if ($errors): ?><ul class="errors" role="alert"><?php foreach ($errors as $message): ?><li><?= h($message) ?></li><?php endforeach; ?></ul><?php endif; ?>
    <dl class="panel">
        <dt>ID</dt><dd><?= h($patient["patient_id"]) ?></dd>
        <dt>Name</dt><dd><?= h($patient["full_name"]) ?></dd>
        <dt>Phone</dt><dd><?= h($patient["phone"]) ?></dd>
        <dt>Gender</dt><dd><?= h($patient["gender"]) ?></dd>
        <dt>Date of birth</dt><dd><?= h($patient["date_of_birth"]) ?></dd>
        <dt>Date registered</dt><dd><?= h($patient["registered"]) ?></dd>
    </dl>
    <p><a class="button" href="edit.php?id=<?= h($id) ?>">Edit patient</a></p>
    <h3>Visits</h3>
    <?php if (!$visits): ?><p>No visits recorded.</p><?php else: ?>
        <ul><?php foreach ($visits as $visit): ?><li><?= h($visit["visit_date"]) ?> — <?= h($visit["notes"]) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <form class="panel" method="post" action="view.php?id=<?= h($id) ?>">
        <h3>Record a visit</h3>
        <label for="visit_date">Visit date</label>
        <input id="visit_date" name="visit_date" type="date" value="<?= h($visitDate) ?>" required>
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes" maxlength="2000"><?= h($notes) ?></textarea>
        <button type="submit">Save visit</button>
    </form>
<?php endif; ?>
<p><a href="list.php">Back to patients</a></p>
<?php require __DIR__ . "/footer.php"; ?>
