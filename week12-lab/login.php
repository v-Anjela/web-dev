<?php
require_once __DIR__ . "/session.php";
start_lab_session();
require __DIR__ . "/users.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$email = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $postedEmail = $_POST["email"] ?? "";
    $postedPassword = $_POST["password"] ?? "";
    $email = is_string($postedEmail) ? trim($postedEmail) : "";
    $password = is_string($postedPassword) ? $postedPassword : "";
    $user = $users[$email] ?? null;

    if ($user !== null && password_verify($password, $user["hash"])) {
        session_regenerate_id(true);
        unset($_SESSION["session_expired"]);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["role"] = $user["role"];
        $_SESSION["last_activity"] = time();
        header("Location: dashboard.php");
        exit;
    }

    $error = "Wrong email or password";
}

$sessionExpired = !empty($_SESSION["session_expired"]);
unset($_SESSION["session_expired"]);
$pageTitle = "C4: Login";
include __DIR__ . "/header.php";
?>
<h2>Login</h2>
<?php if ($sessionExpired): ?>
    <p role="status">Your session expired. Please log in again.</p>
<?php endif; ?>
<?php if ($error !== ""): ?>
    <p class="errors" role="alert"><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
<?php endif; ?>
<form action="login.php" method="post">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" autocomplete="username" value="<?= htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?>" required>

    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>

    <button type="submit">Log in</button>
</form>
<?php include __DIR__ . "/footer.php"; ?>
