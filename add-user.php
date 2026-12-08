<?php
require_once __DIR__ . "/includes/session.php";
require_once __DIR__ . "/includes/functions.php";
start_project_session();

$dbError = false;
try {
    require __DIR__ . "/includes/db.php";
    $userCount = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
} catch (PDOException $exception) {
    $dbError = true;
    $userCount = -1;
}
$isBootstrap = $userCount === 0;

if (!$dbError && !$isBootstrap) {
    require __DIR__ . "/includes/auth.php";
    project_require_admin();
}

$values = ["full_name" => "", "email" => "", "role" => "staff"];
$errors = [];
$saved = false;
if (!$dbError && $_SERVER["REQUEST_METHOD"] === "POST") {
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
        try {
            $insert = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)");
            $insert->execute([
                $values["full_name"],
                $values["email"],
                password_hash($password, PASSWORD_DEFAULT),
                $values["role"]
            ]);
            if ($isBootstrap) {
                header("Location: login.php?created=1");
                exit;
            }
            $saved = true;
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

$pageTitle = "Event Booking Platform | Create Staff Account";
$pageHeading = $isBootstrap ? "Create Administrator" : "Add User";
$pageSubtitle = $isBootstrap ? "Create the first administrator account." : "Create a staff or administrator account.";
require __DIR__ . "/includes/header.php";
?>
<main>
    <section class="content-section">
        <h2><?= project_h($pageHeading) ?></h2>
        <?php if ($dbError): ?><p class="field-error" role="alert">Database connection failed.</p><?php endif; ?>
        <?php if ($isBootstrap && !$dbError): ?><p>The first account is assigned the admin role.</p><?php endif; ?>
        <?php if ($saved): ?><p role="status">Account created.</p><?php endif; ?>
        <?php if ($errors): ?><ul class="field-error" role="alert"><?php foreach ($errors as $error): ?><li><?= project_h($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <?php if (!$dbError): ?>
            <form class="project-form" method="post" action="add-user.php">
                <div class="form-group">
                    <label for="full_name">Full name</label>
                    <input id="full_name" name="full_name" maxlength="100" value="<?= project_h($values["full_name"]) ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" maxlength="150" value="<?= project_h($values["email"]) ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
                </div>
                <?php if (!$isBootstrap): ?>
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role">
                            <option value="staff" <?= $values["role"] === "staff" ? "selected" : "" ?>>Staff</option>
                            <option value="admin" <?= $values["role"] === "admin" ? "selected" : "" ?>>Admin</option>
                        </select>
                    </div>
                <?php endif; ?>
                <button type="submit" class="btn form-button">Create account</button>
            </form>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
