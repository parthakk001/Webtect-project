<?php
// Shared helpers: session start, login check, timeout, CSRF token, JSON output.
require_once __DIR__ . "/config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        "lifetime" => 0,
        "path"     => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]);
    session_start();
}

// Short helper to print user data safely in HTML
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, "UTF-8");
}

// Send a JSON reply and stop
function json_out($data, $status = 200) {
    http_response_code($status);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($data);
    exit;
}

// CSRF token: a secret value stored in the session and sent back with every POST
function csrf_token() {
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function csrf_valid() {
    $sent = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? ($_POST["csrf"] ?? "");
    return !empty($_SESSION["csrf"]) && hash_equals($_SESSION["csrf"], $sent);
}

// Make sure the visitor is logged in with the right role and the session is not expired.
// $json = true is used by the AJAX files so they answer with JSON instead of redirecting.
// $touch = false means "do not reset the idle timer" (used by AJAX so the countdown stays correct).
function require_login($role, $json = false, $touch = true) {
    $loginUrl = "login.php?role=" . urlencode($role);

    if (empty($_SESSION["user_id"]) || empty($_SESSION["role"])) {
        if ($json) {
            json_out(["error" => "Please log in first.", "redirect" => $loginUrl], 401);
        }
        header("Location: " . $loginUrl);
        exit;
    }

    $idle = time() - ($_SESSION["last_activity"] ?? 0);
    if ($idle > SESSION_TIMEOUT) {
        $expiredUrl = "../Model/logout.php?expired=1&role=" . urlencode($_SESSION["role"]);
        if ($json) {
            json_out(["error" => "Your session expired.", "redirect" => $expiredUrl], 401);
        }
        header("Location: " . $expiredUrl);
        exit;
    }

    if ($_SESSION["role"] !== $role) {
        if ($json) {
            json_out(["error" => "Access denied."], 403);
        }
        header("Location: dashboard.php");
        exit;
    }

    if ($touch) {
        $_SESSION["last_activity"] = time();
    }
}

// True if a user with this role is logged in and the session has not expired
function has_role($role) {
    if (($_SESSION["role"] ?? "") !== $role || time() - ($_SESSION["last_activity"] ?? 0) > SESSION_TIMEOUT) {
        return false;
    }
    $_SESSION["last_activity"] = time();
    return true;
}

// Every POST sent by AJAX must carry a valid CSRF token
function require_post_with_csrf() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        json_out(["error" => "POST request required."], 405);
    }
    if (!csrf_valid()) {
        json_out(["error" => "Security token mismatch. Please reload the page."], 403);
    }
}
