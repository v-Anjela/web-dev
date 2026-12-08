<?php
require_once __DIR__ . "/includes/session.php";
start_project_session();
require_once __DIR__ . "/includes/functions.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$loginError = "";
$email = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $postedEmail = $_POST["email"] ?? "";
    $postedPassword = $_POST["password"] ?? "";
    $email = is_string($postedEmail) ? trim($postedEmail) : "";
    $password = is_string($postedPassword) ? $postedPassword : "";
    try {
        require __DIR__ . "/includes/db.php";
        $statement = $pdo->prepare("SELECT id, full_name, password_hash, role FROM users WHERE email = ?");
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
        $loginError = "Wrong email or password.";
    } catch (PDOException $exception) {
        $loginError = "Login is temporarily unavailable. Please try again later.";
    }
}

$accountCreated = ($_GET["created"] ?? "") === "1";
$pageTitle = "Event Booking Platform | Log in";
$pageHeading = "Log in";
$pageSubtitle = "Sign in to view and manage event bookings.";
require __DIR__ . "/includes/header.php";
?>
<main>
    <section class="content-section">
        <h2>Account login</h2>
        <?php if ($accountCreated): ?>
            <p role="status">Administrator account created. Sign in to continue.</p>
        <?php endif; ?>
        <?php if ($loginError !== ""): ?>
            <p class="field-error" role="alert"><?= project_h($loginError) ?></p>
        <?php endif; ?>
        <form class="project-form" action="login.php" method="post">
            <div class="form-group">
                <label for="login-email">Email</label>
                <input id="login-email" name="email" type="email" autocomplete="username"
                       value="<?= project_h($email) ?>" required>
            </div>
            <div class="form-group">
                <label for="login-password">Password</label>
                <input id="login-password" name="password" type="password"
                       autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn form-button">Log in</button>
        </form>
    </section>
    <p class="content-section">First run? <a href="add-user.php">Create the first administrator account</a>.</p>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
