<?php
// GET returns the security token. POST creates a new account.
require_once __DIR__ . "/../auth.php";

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    json_out(["csrf" => csrf_token()]);
}
require_post_with_csrf();
require_once __DIR__ . "/../db.php";

function field($name) {
    return trim((string) ($_POST[$name] ?? ""));
}

// Longest ID for each role (some tables only hold 10 characters)
$maxLength = ["student" => 10, "staff" => 10, "manager" => 20, "accountant" => 20];
$genders = ["male" => "Male", "female" => "Female", "other" => "Other"];

$role = field("role");
$id = field("user_id");
$name = field("full_name");
$email = field("email");
$phone = field("phone");
$gender = $genders[field("gender")] ?? "";
$password = (string) ($_POST["password"] ?? "");

if (!isset($maxLength[$role]) || !preg_match('/^[A-Za-z0-9_-]{4,}$/', $id) || strlen($id) > $maxLength[$role]) {
    json_out(["error" => "The ID must be 4 or more letters, numbers, - or _ (not too long)."], 422);
}
if ($name === "" || strlen($name) > 80 || strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !preg_match('/^\d{11}$/', $phone) || $gender === "") {
    json_out(["error" => "Please fill in all fields correctly."], 422);
}
if (strlen($password) < 6 || !preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password)
    || !preg_match('/[0-9]/', $password) || !preg_match('/[^A-Za-z0-9]/', $password)) {
    json_out(["error" => "Password is too weak."], 422);
}

try {
    $conn->begin_transaction();

    // If the manager already added this student, the email must match
    if ($role === "student") {
        $stmt = $conn->prepare("SELECT email FROM students WHERE student_id = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $student = $stmt->get_result()->fetch_assoc();
        if ($student && !empty($student["email"]) && strcasecmp($student["email"], $email) !== 0) {
            json_out(["error" => "This email does not match the hostel record for this ID."], 422);
        }
        if (!$student) {
            $stmt = $conn->prepare("INSERT INTO students (student_id, full_name, email, phone, gender) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $id, $name, $email, $phone, $gender);
            $stmt->execute();
        }
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (user_id, full_name, email, role, password_hash) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $id, $name, $email, $role, $hash);
    $stmt->execute();

    $conn->commit();
} catch (mysqli_sql_exception $ex) {
    $conn->rollback();
    if ($ex->getCode() === 1062) {
        json_out(["error" => "This ID is already registered."], 409);
    }
    json_out(["error" => "Registration failed. Please try again."], 500);
}

json_out(["success" => true]);
