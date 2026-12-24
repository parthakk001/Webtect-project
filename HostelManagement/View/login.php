<?php
require_once __DIR__ . "/../Model/auth.php";
require_once __DIR__ . "/../Model/db.php";

// Which login page is this? (student or staff)
$role = $_POST["role"] ?? ($_GET["role"] ?? "student");
if (!in_array($role, ["student", "staff", "manager", "accountant"], true)) {
    $role = "student";
}

// Already logged in and session still alive? Go straight to the dashboard.
if (!empty($_SESSION["user_id"]) && (time() - ($_SESSION["last_activity"] ?? 0)) <= SESSION_TIMEOUT) {
    header("Location: dashboard.php");
    exit;
}

$pages = [
    "student" => [
        "title"   => "Student Login",
        "welcome" => "Welcome, Student! Login to view your hostel details.",
        "idLabel" => "Student ID",
        "class"   => "student-login"
    ],
    "staff" => [
        "title"   => "Staff Login",
        "welcome" => "Welcome back! Access your hostel staff portal.",
        "idLabel" => "Staff ID",
        "class"   => "staff-login"
    ],
    "manager" => [
        "title"   => "Manager Login",
        "welcome" => "Login to manage students, rooms and payments.",
        "idLabel" => "Manager ID",
        "class"   => "staff-login"
    ],
    "accountant" => [
        "title"   => "Accountant Login",
        "welcome" => "Login to manage income, expenses and receipts.",
        "idLabel" => "Accountant ID",
        "class"   => "staff-login"
    ]
];
$page = $pages[$role];

$errors = ["id" => "", "password" => "", "form" => ""];
$notice = "";

if (isset($_GET["expired"])) {
    $notice = "Your session expired. Please log in again.";
} elseif (isset($_GET["loggedout"])) {
    $notice = "You have been logged out.";
}

// Cookie: remembered ID (only the ID, never the password)
$cookieName = "remember_" . $role;
$id = $_COOKIE[$cookieName] ?? "";
$remember = isset($_COOKIE[$cookieName]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = trim($_POST["user_id"] ?? "");
    $password = $_POST["password"] ?? "";
    $remember = isset($_POST["remember"]);

    if (!csrf_valid()) {
        $errors["form"] = "Security token mismatch. Please reload the page and try again.";
    } elseif (!empty($_SESSION["lock_until"]) && time() < $_SESSION["lock_until"]) {
        $wait = $_SESSION["lock_until"] - time();
        $errors["form"] = "Too many wrong attempts. Please wait " . $wait . " seconds.";
    } else {
        // ----- Form validation -----
        if ($id === "") {
            $errors["id"] = "Please enter your " . $page["idLabel"] . ".";
        } elseif (!preg_match('/^[A-Za-z0-9_-]{3,20}$/', $id)) {
            $errors["id"] = "Use 3-20 letters, numbers, - or _ only.";
        }

        if ($password === "") {
            $errors["password"] = "Please enter your password.";
        } elseif (strlen($password) < 6) {
            $errors["password"] = "Password must be at least 6 characters.";
        }

        // ----- Check the database only if the form itself is valid -----
        if ($errors["id"] === "" && $errors["password"] === "") {
            $stmt = $conn->prepare("SELECT user_id, full_name, password_hash FROM users WHERE user_id = ? AND role = ?");
            $stmt->bind_param("ss", $id, $role);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();

            if ($row && password_verify($password, $row["password_hash"])) {
                session_regenerate_id(true);
                unset($_SESSION["fails"], $_SESSION["lock_until"]);

                $_SESSION["user_id"] = $row["user_id"];
                $_SESSION["full_name"] = $row["full_name"];
                $_SESSION["role"] = $role;
                $_SESSION["login_time"] = time();
                $_SESSION["last_activity"] = time();

                // Cookie 1: remember the ID for 30 days if the box was ticked
                $thirtyDays = ["expires" => time() + 60 * 60 * 24 * 30, "path" => "/", "httponly" => true, "samesite" => "Lax"];
                if ($remember) {
                    setcookie($cookieName, $row["user_id"], $thirtyDays);
                } else {
                    setcookie($cookieName, "", ["expires" => time() - 3600, "path" => "/"]);
                }

                // Cookie 2: remember when this browser logged in last
                $_SESSION["last_visit"] = $_COOKIE["last_login"] ?? "";
                setcookie("last_login", date("d M Y, h:i A"), $thirtyDays);

                header("Location: dashboard.php");
                exit;
            }

            // Wrong ID or password: count the failure
            $_SESSION["fails"] = ($_SESSION["fails"] ?? 0) + 1;
            if ($_SESSION["fails"] >= MAX_LOGIN_ATTEMPTS) {
                $_SESSION["lock_until"] = time() + LOCK_SECONDS;
                $_SESSION["fails"] = 0;
                $errors["form"] = "Too many wrong attempts. Please wait " . LOCK_SECONDS . " seconds.";
            } else {
                $errors["form"] = "Wrong " . $page["idLabel"] . " or password.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page["title"]) ?></title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-body">

    <div class="login-box <?= e($page["class"]) ?>">

        <h1><?= e($page["title"]) ?></h1>
        <p><?= e($page["welcome"]) ?></p>

        <?php if ($notice !== "") { ?>
            <div class="form-notice"><?= e($notice) ?></div>
        <?php } ?>
        <?php if ($errors["form"] !== "") { ?>
            <div class="form-error"><?= e($errors["form"]) ?></div>
        <?php } ?>

        <form method="post" action="login.php" id="loginForm" novalidate>
            <input type="hidden" name="role" value="<?= e($role) ?>">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

            <label for="user_id"><?= e($page["idLabel"]) ?></label>
            <input type="text" id="user_id" name="user_id"
                   placeholder="Enter your <?= e(strtolower($page["idLabel"])) ?>"
                   value="<?= e($id) ?>">
            <span class="field-error" id="idError"><?= e($errors["id"]) ?></span>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password">
            <span class="field-error" id="passwordError"><?= e($errors["password"]) ?></span>

            <label class="remember-row">
                <input type="checkbox" name="remember" <?= $remember ? "checked" : "" ?>>
                Remember my <?= e($page["idLabel"]) ?> on this browser
            </label>

            <button type="submit">Login</button>
        </form>

        <a class="back-link" href="manager_regi.html?role=<?= e($role) ?>">No account? Register</a>
        <a class="back-link" href="first.html">Back to Home</a>

    </div>

    <script>
        var idLabel = <?= json_encode($page["idLabel"]) ?>;
    </script>
    <script src="../Controller/login.js"></script>
</body>
</html>
