<?php
require_once __DIR__ . '/../config/db.php';
requireAccountant();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"] ?? "";

    $stmt = mysqli_prepare($conn, "DELETE FROM expenses WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    echo json_encode(["ok" => true]);
}
?>
