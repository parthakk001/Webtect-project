<?php
// AJAX endpoint (returns JSON): payment records and totals of the logged-in student.
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/db.php";

require_login("student", true, false);

$studentId = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT payment_id, fee_month, total_fee, paid_amount, due_amount, payment_date, payment_method, payment_status
                        FROM payments WHERE student_id = ? ORDER BY fee_month DESC");
$stmt->bind_param("s", $studentId);
$stmt->execute();
$result = $stmt->get_result();

$payments = [];
$total = 0;
$paid = 0;
$due = 0;
while ($row = $result->fetch_assoc()) {
    $total += (float) $row["total_fee"];
    $paid += (float) $row["paid_amount"];
    $due += (float) $row["due_amount"];
    $payments[] = $row;
}

json_out([
    "student"  => ["id" => $studentId, "name" => $_SESSION["full_name"]],
    "payments" => $payments,
    "totals"   => [
        "total" => number_format($total, 2, ".", ""),
        "paid"  => number_format($paid, 2, ".", ""),
        "due"   => number_format($due, 2, ".", ""),
        "count" => count($payments)
    ]
]);
