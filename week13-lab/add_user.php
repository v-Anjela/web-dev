<?php
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/session.php";
start_week13_session();
require __DIR__ . "/db.php";
$userCount = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$isBootstrap = $userCount === 0;

if (!$isBootstrap) {
    require __DIR__ . "/auth.php";
    require_admin();
}

$values = ["full_name" => "", "email" => "", "role" => "staff"];
$errors = [];
$saved = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($values as $field => $default) {
        $input = $_POST[$field] ?? $default;
        $values[$field] = is_string($input) ? trim($input) : $default;
    }
    $passwordInput = $_POST["password"] ?? "";
    $password = is_string($passwordInput) ? $passwordInput : "";

    if (strlen($values["full_name"]) < 3 || strlen($values["full_name"]) > 100) {
        $errors["full_name"] = "Enter a name between 3 and 100 characters.";
    }
    if (!filter_var($values["email"], FILTER_VALIDATE_EMAIL) || strlen($values["email"]) > 150) {
        $errors["email"] = "Enter a valid email address.";
    }
    if (strlen($password) < 8) {
        $errors["password"] = "Use a password with at least 8 characters.";
    }
    if ($isBootstrap) {
        $values["role"] = "admin";
    } elseif (!in_array($values["role"], ["admin", "staff"], true)) {
        $errors["role"] = "Choose admin or staff.";
    }

    if (!$errors) {
        $statement = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)");
        try {
            $statement->execute([
                $values["full_name"],
                $values["email"],
                password_hash($password, PASSWORD_DEFAULT),
                $values["role"]
            ]);
            $saved = true;
            if ($isBootstrap) {
                set_flash("Admin account created. Sign in with that account, then add a staff account.");
                header("Location: login.php");
                exit;
            }
            $values = ["full_name" => "", "email" => "", "role" => "staff"];
        } catch (PDOException $exception) {
            if ($exception->getCode() === "23000") {
                $errors["email"] = "An account with that email already exists.";
            } else {
                error_log($exception->getMessage());
                $errors["form"] = "The account could not be saved.";
            }
        }
    }
}

$pageTitle = "Clinic Records | Add Staff";
require __DIR__ . "/header.php";
?>
<h2><?= $isBootstrap ? "Create the first administrator" : "Add a staff account" ?></h2>
<?php if ($isBootstrap): ?><p class="notice">The first account is assigned the admin role.</p><?php endif; ?>
<?php if ($saved): ?><p class="notice" role="status">Account created.</p><?php endif; ?>
<?php if ($errors): ?><ul class="errors" role="alert"><?php foreach ($errors as $message): ?><li><?= h($message) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form class="panel" method="post" action="add_user.php">
    <label for="full_name">Full name</label>
    <input id="full_name" name="full_name" maxlength="100" value="<?= h($values["full_name"]) ?>" required>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" maxlength="150" value="<?= h($values["email"]) ?>" required>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
    <?php if (!$isBootstrap): ?>
        <label for="role">Role</label>
        <select id="role" name="role">
            <option value="staff" <?= $values["role"] === "staff" ? "selected" : "" ?>>Staff</option>
            <option value="admin" <?= $values["role"] === "admin" ? "selected" : "" ?>>Admin</option>
        </select>
    <?php endif; ?>
    <button type="submit">Create account</button>
</form>
<?php require __DIR__ . "/footer.php"; ?>
