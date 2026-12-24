<?php
header("Content-Type: application/json");
require_once __DIR__ . '/../config/db.php';
requireStaff();

$staffId = trim($_POST["staffId"] ?? "");
$rooms   = json_decode($_POST["rooms"] ?? "", true);   // JSON text -> PHP array

if ($staffId == "" || !is_array($rooms) || count($rooms) == 0) {
    echo json_encode(array("error" => "Please fill all fields"));
    exit;
}

$stmt = $conn->prepare("INSERT INTO room_inspections (staff_id, room_no, start_time, end_time) VALUES (?, ?, ?, ?)");

foreach ($rooms as $r) {
    $stmt->bind_param("ssss", $staffId, $r["room"], $r["start"], $r["end"]);
    $stmt->execute();
}

echo json_encode(array("success" => "Room inspection posted"));
