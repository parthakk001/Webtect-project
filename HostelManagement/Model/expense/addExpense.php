<?php
require __DIR__ . "/validateExpense.php";

$sql = "INSERT INTO expenses (category, amount, expense_date, description) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sdss", $category, $amount, $date, $desc);
mysqli_stmt_execute($stmt);

echo json_encode(["ok" => true]);
?>
