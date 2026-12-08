<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/db.php";
$idInput = $_SERVER["REQUEST_METHOD"] === "POST" ? ($_POST["id"] ?? "") : ($_GET["id"] ?? "");
$id = is_string($idInput) && ctype_digit($idInput) ? (int) $idInput : 0;
$find = $pdo->prepare("SELECT * FROM patients WHERE patient_id = ?");
$find->execute([$id]);
$patient = $find->fetch();
$errors = [];
$values = $patient ? patient_form_values($patient) : ["full_name" => "", "phone" => "", "gender" => "", "date_of_birth" => "", "registered" => ""];

if ($patient && $_SERVER["REQUEST_METHOD"] === "POST") {
    $values = patient_form_values($_POST);
    $errors = validate_patient($values);
    if (!$errors) {
        $update = $pdo->prepare("UPDATE patients SET full_name = ?, phone = ?, gender = ?, date_of_birth = ?, registered = ? WHERE patient_id = ?");
        $update->execute(array_merge(array_values($values), [$id]));
        header("Location: view.php?id=" . $id);
        exit;
    }
}
$pageTitle = "Clinic Records | Edit Patient";
require __DIR__ . "/header.php";
?>
<h2>Edit patient</h2>
<?php if (!$patient): ?>
    <p>Patient not found.</p>
<?php else: ?>
    <?php if ($errors): ?><ul class="errors" role="alert"><?php foreach ($errors as $message): ?><li><?= h($message) ?></li><?php endforeach; ?></ul><?php endif; ?>
    <form class="patient-form" method="post" action="edit.php">
        <input type="hidden" name="id" value="<?= h($id) ?>">
        <label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="100" value="<?= h($values["full_name"]) ?>" required>
        <?php if (isset($errors["full_name"])): ?><p class="field-error"><?= h($errors["full_name"]) ?></p><?php endif; ?>
        <label for="phone">Phone</label><input id="phone" name="phone" type="tel" maxlength="15" value="<?= h($values["phone"]) ?>">
        <?php if (isset($errors["phone"])): ?><p class="field-error"><?= h($errors["phone"]) ?></p><?php endif; ?>
        <label for="gender">Gender</label><input id="gender" name="gender" maxlength="10" value="<?= h($values["gender"]) ?>">
        <label for="date_of_birth">Date of birth</label><input id="date_of_birth" name="date_of_birth" type="date" value="<?= h($values["date_of_birth"]) ?>">
        <?php if (isset($errors["date_of_birth"])): ?><p class="field-error"><?= h($errors["date_of_birth"]) ?></p><?php endif; ?>
        <label for="registered">Date registered</label><input id="registered" name="registered" type="date" value="<?= h($values["registered"]) ?>">
        <?php if (isset($errors["registered"])): ?><p class="field-error"><?= h($errors["registered"]) ?></p><?php endif; ?>
        <button type="submit">Update patient</button>
    </form>
<?php endif; ?>
<p><a href="list.php">Back to patients</a></p>
<?php require __DIR__ . "/footer.php"; ?>
