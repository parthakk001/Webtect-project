<?php
require_once __DIR__ . '/../config/db.php';
requireAccountant();

$result = mysqli_query($conn, "SELECT * FROM fee_payments ORDER BY id DESC");

$receipts = [];
while ($row = mysqli_fetch_assoc($result)) {
    $receipts[] = $row;
}

echo json_encode($receipts);
?>
