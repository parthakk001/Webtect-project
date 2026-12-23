<?php
require "../auth/checkSession.php";
require "../config/db.php";

$sql = "SELECT * FROM expenses ORDER BY expense_date DESC, id DESC";
$result = mysqli_query($conn, $sql);

$expenses = [];
while ($row = mysqli_fetch_assoc($result)) {
    $expenses[] = $row;
}

echo json_encode($expenses);
?>
