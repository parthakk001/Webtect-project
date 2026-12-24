<?php
require_once __DIR__ . '/../config/db.php';
requireAccountant();

$errors = [];

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit;
}

$category = $_POST["category"] ?? "";
$amount = trim($_POST["amount"] ?? "");
$date = trim($_POST["date"] ?? "");
$desc = trim($_POST["desc"] ?? "");

if (!in_array($category, ["Food", "Electricity", "Water", "Repairs", "Other"], true)) {
    $errors["category"] = "Please select a valid category.";
}

if ($amount === "") {
    $errors["amount"] = "Amount is required.";
} elseif (!is_numeric($amount) || $amount <= 0) {
    $errors["amount"] = "Amount must be a number more than 0.";
}

$d = DateTime::createFromFormat("Y-m-d", $date);
if (!$d || $d->format("Y-m-d") !== $date) {
    $errors["date"] = "Invalid date.";
} elseif ($d > new DateTime()) {
    $errors["date"] = "Date cannot be in the future.";
}

if (strlen($desc) > 200) {
    $errors["desc"] = "Description must not exceed 200 characters.";
}

if (!empty($errors)) {
    echo json_encode(["errors" => $errors]);
    exit;
}
?>
