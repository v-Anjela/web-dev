<?php
function start_lab_session()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params([
            "lifetime" => 0,
            "path" => "/week12-lab/",
            "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
            "httponly" => true,
            "samesite" => "Lax"
        ]);
        session_start();
    }

    if (isset($_SESSION["last_activity"]) && time() - (int) $_SESSION["last_activity"] > 900) {
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION["session_expired"] = true;
    }

    $_SESSION["last_activity"] = time();
}
