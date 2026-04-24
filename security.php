<?php

const APP_SESSION_TIMEOUT = 1800;

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        refresh_session_timeout();
        return;
    }

    $https = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";

    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "domain" => "",
        "secure" => $https,
        "httponly" => true,
        "samesite" => "Lax",
    ]);

    ini_set("session.use_only_cookies", "1");
    ini_set("session.cookie_httponly", "1");
    ini_set("session.use_strict_mode", "1");

    session_start();
    refresh_session_timeout();
}

function refresh_session_timeout(): void
{
    $now = time();

    if (isset($_SESSION["last_activity"]) && ($now - (int) $_SESSION["last_activity"]) > APP_SESSION_TIMEOUT) {
        session_unset();
        session_destroy();
        session_start();
    }

    $_SESSION["last_activity"] = $now;
}

function require_login(string $redirect = "login.html"): void
{
    start_secure_session();

    if (empty($_SESSION["usuario_id"])) {
        header("Location: " . $redirect);
        exit();
    }
}

function require_admin(string $redirect = "../login.html"): void
{
    require_login($redirect);

    if (($_SESSION["rol"] ?? "") !== "admin") {
        header("Location: " . $redirect);
        exit();
    }
}

function csrf_token(): string
{
    start_secure_session();

    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

function verify_csrf_or_abort(): void
{
    start_secure_session();

    $token = $_POST["csrf_token"] ?? "";
    $sessionToken = $_SESSION["csrf_token"] ?? "";

    if (!is_string($token) || !is_string($sessionToken) || $token === "" || !hash_equals($sessionToken, $token)) {
        http_response_code(403);
        exit("Solicitud invalida.");
    }
}
