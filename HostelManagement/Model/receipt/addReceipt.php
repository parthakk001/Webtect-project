<?php
require_once __DIR__ . '/../config/db.php';
requireAccountant();

$errors = [];

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit;
}

$name = trim($_POST["name"] ?? "");
$studentId = trim($_POST["studentId"] ?? "");
$room = trim($_POST["room"] ?? "");
$month = trim($_POST["month"] ?? "");
$amount = trim($_POST["amount"] ?? "");
$method = $_POST["method"] ?? "";
$date = trim($_POST["date"] ?? "");

if ($name === "") {
    $errors["name"] = "Student name is required.";
} elseif (strlen($name) < 3 || strlen($name) > 50) {
    $errors["name"] = "Name must be 3 to 50 characters.";
} elseif (!preg_match("/^[a-zA-Z .'-]+$/", $name)) {
    $errors["name"] = "Only letters, spaces, dot, apostrophe and hyphen are allowed.";
}

if ($studentId === "") {
    $errors["studentId"] = "Student ID is required.";
} elseif (!preg_match("/^[0-9-]+$/", $studentId)) {
    $errors["studentId"] = "Student ID can have only numbers and hyphen.";
}

if (strlen($room) > 10) {
    $errors["room"] = "Room no. is too long.";
}

if (!preg_match("/^20[0-9]{2}-(0[1-9]|1[0-2])$/", $month)) {
    $errors["month"] = "Invalid fee month or year.";
}

if ($amount === "") {
    $errors["amount"] = "Amount is required.";
} elseif (!is_numeric($amount) || $amount <= 0) {
    $errors["amount"] = "Amount must be a number more than 0.";
}

if (!in_array($method, ["Cash", "bKash", "Nagad", "Bank transfer"], true)) {
    $errors["method"] = "Please select a valid payment method.";
}

$d = DateTime::createFromFormat("Y-m-d", $date);
if (!$d || $d->format("Y-m-d") !== $date) {
    $errors["date"] = "Invalid date.";
} elseif ($d > new DateTime()) {
    $errors["date"] = "Date cannot be in the future.";
}

// duplicate entry check
$stmt = mysqli_prepare($conn, "SELECT id FROM fee_payments WHERE student_id = ? AND fee_month = ?");
mysqli_stmt_bind_param($stmt, "ss", $studentId, $month);
mysqli_stmt_execute($stmt);
if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
    $errors["month"] = "A payment for this student and month already exists.";
}

if (!empty($errors)) {
    echo json_encode(["errors" => $errors]);
    exit;
}

$sql = "INSERT INTO fee_payments (student_name, student_id, room, fee_month, amount, method, pay_date)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssssdss", $name, $studentId, $room, $month, $amount, $method, $date);
mysqli_stmt_execute($stmt);

echo json_encode(["id" => mysqli_insert_id($conn)]);
?>
