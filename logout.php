<?php
require_once __DIR__ . "/includes/session.php";
start_project_session();

$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), "", time() - 42000, $cookie["path"], $cookie["domain"], $cookie["secure"], $cookie["httponly"]);
session_destroy();
header("Location: login.php");
exit;
