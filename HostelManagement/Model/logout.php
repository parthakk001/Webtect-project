<?php
session_start();

$role = $_SESSION["role"] ?? ($_GET["role"] ?? "student");
if (!in_array($role, ["student", "staff", "manager", "accountant"], true)) {
    $role = "student";
}

// Remove all session data and the session cookie
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(session_name(), "", time() - 3600, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
}
session_destroy();

// The "remember my ID" cookie is kept on purpose, so the login box can still be pre-filled.
$flag = isset($_GET["expired"]) ? "expired=1" : "loggedout=1";
header("Location: ../View/login.php?role=" . urlencode($role) . "&" . $flag);
exit;
