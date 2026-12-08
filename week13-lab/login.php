<?php
require_once __DIR__ . "/helpers.php";
require_once __DIR__ . "/session.php";
start_week13_session();
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$email = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $emailInput = $_POST["email"] ?? "";
    $passwordInput = $_POST["password"] ?? "";
    $email = is_string($emailInput) ? trim($emailInput) : "";
    $password = is_string($passwordInput) ? $passwordInput : "";
    require __DIR__ . "/db.php";
    $statement = $pdo->prepare("SELECT id, full_name, email, password_hash, role FROM users WHERE email = ?");
    $statement->execute([$email]);
    $user = $statement->fetch();
    if ($user && password_verify($password, $user["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = (int) $user["id"];
        $_SESSION["user_name"] = $user["full_name"];
        $_SESSION["role"] = $user["role"];
        header("Location: dashboard.php");
        exit;
    }
    $error = "Wrong email or password";
}

$notice = take_flash();
$pageTitle = "Clinic Records | Login";
require __DIR__ . "/header.php";
?>
<h2>Staff login</h2>
<?php if ($notice !== ""): ?><p class="notice" role="status"><?= h($notice) ?></p><?php endif; ?>
<?php if ($error !== ""): ?><p class="errors" role="alert"><?= h($error) ?></p><?php endif; ?>
<form class="login-form" method="post" action="login.php">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" autocomplete="username"
           value="<?= h($email) ?>" required>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <button type="submit">Log in</button>
</form>
<?php require __DIR__ . "/footer.php"; ?>
