<?php
function start_project_session()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $scriptDirectory = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "/"));
    $cookiePath = rtrim($scriptDirectory, "/") . "/";
    if ($cookiePath === "//") {
        $cookiePath = "/";
    }

    session_set_cookie_params([
        "lifetime" => 0,
        "path" => $cookiePath,
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ]);
    session_start();
}
