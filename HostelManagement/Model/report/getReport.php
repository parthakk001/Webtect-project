<?php
require_once __DIR__ . '/../config/db.php';
requireAccountant();

$key = $_GET["key"] ?? "";   // 2026, 2026-12 or 2026-12-21
if (!preg_match("/^20[0-9]{2}(-(0[1-9]|1[0-2])(-[0-9]{2})?)?$/", $key)) {
    echo json_encode(["errors" => ["period" => "Invalid period."]]);
    exit;
}
$like = $key . "%";

$stmt = mysqli_prepare($conn, "SELECT * FROM fee_payments WHERE pay_date LIKE ?");
mysqli_stmt_bind_param($stmt, "s", $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$payments = [];
while ($row = mysqli_fetch_assoc($result)) {
    $payments[] = $row;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM expenses WHERE expense_date LIKE ?");
mysqli_stmt_bind_param($stmt, "s", $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$expenses = [];
while ($row = mysqli_fetch_assoc($result)) {
    $expenses[] = $row;
}

echo json_encode(["payments" => $payments, "expenses" => $expenses]);
?>
