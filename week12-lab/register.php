<?php
$pageTitle = "B2–B5: Registration";
$values = [
    "full_name" => "",
    "email" => "",
    "phone" => "",
    "age" => ""
];
$errors = [];
$received = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($values as $field => $defaultValue) {
        $postedValue = $_POST[$field] ?? $defaultValue;
        $values[$field] = is_string($postedValue) ? trim($postedValue) : "";
    }

    if (strlen($values["full_name"]) < 3) {
        $errors[] = "Full name must be at least 3 characters.";
    }
    if (!filter_var($values["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if (!preg_match("/^0[17][0-9]{8}$/", $values["phone"])) {
        $errors[] = "Enter a 10-digit phone number starting with 07 or 01.";
    }
    $age = filter_var($values["age"], FILTER_VALIDATE_INT);
    if ($age === false || $age < 16 || $age > 100) {
        $errors[] = "Age must be a whole number from 16 to 100.";
    }
    $received = count($errors) === 0;
}

include __DIR__ . "/header.php";
?>
<h2>Register</h2>
<?php if ($errors): ?>
    <ul class="errors" role="alert">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></li>
        <?php endforeach; ?>
    </ul>
<?php elseif ($received): ?>
    <p role="status">Registration received</p>
    <p>
        Received: <?= htmlspecialchars($values["full_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>,
        <?= htmlspecialchars($values["email"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>,
        <?= htmlspecialchars($values["phone"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>,
        age <?= htmlspecialchars($values["age"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>.
    </p>
<?php endif; ?>
<form action="register.php" method="post">
    <label for="full_name">Full name</label>
    <input id="full_name" name="full_name" type="text" value="<?= htmlspecialchars($values["full_name"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" required minlength="3">

    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= htmlspecialchars($values["email"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" required>

    <label for="phone">Phone</label>
    <input id="phone" name="phone" type="tel" value="<?= htmlspecialchars($values["phone"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" required>

    <label for="age">Age</label>
    <input id="age" name="age" type="number" value="<?= htmlspecialchars($values["age"], ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" min="16" max="100" step="1" required>

    <button type="submit">Register</button>
</form>
<?php include __DIR__ . "/footer.php"; ?>
