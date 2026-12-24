<?php
require __DIR__ . "/validateExpense.php";

$id = $_POST["id"] ?? 0;

$sql = "UPDATE expenses SET category = ?, amount = ?, expense_date = ?, description = ? WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sdssi", $category, $amount, $date, $desc, $id);
mysqli_stmt_execute($stmt);

echo json_encode(["ok" => true]);
?>
