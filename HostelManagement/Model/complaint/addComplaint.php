<?php
header("Content-Type: application/json");
require_once __DIR__ . '/../config/db.php';
requireStaff();

$staffId   = trim($_POST["staffId"] ?? "");
$room      = trim($_POST["room"] ?? "");
$complaint = trim($_POST["complaint"] ?? "");

if ($staffId == "" || $room == "" || $complaint == "") {
    echo json_encode(array("error" => "Please fill all fields"));
    exit;
}

$stmt = $conn->prepare("INSERT INTO staff_complaints (staff_id, room_no, complaint) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $staffId, $room, $complaint);
$stmt->execute();

echo json_encode(array("success" => "Complaint posted"));
