<?php
header("Content-Type: application/json");
require_once __DIR__ . '/../config/db.php';
requireStaff();

$name     = trim($_POST["studentName"] ?? "");
$id       = trim($_POST["studentID"] ?? "");
$room     = trim($_POST["room"] ?? "");
$checkIn  = $_POST["checkIn"] ?? "";
$checkOut = $_POST["checkOut"] ?? "";   // empty if the student is not leaving

if ($name == "" || $id == "" || $room == "" || $checkIn == "") {
    echo json_encode(array("error" => "Please fill all fields"));
    exit;
}

$stmt = $conn->prepare("INSERT INTO check_in_out (student_name, student_id, room_no, check_in, check_out) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $id, $room, $checkIn, $checkOut);
$stmt->execute();

echo json_encode(array("success" => "Saved successfully"));
