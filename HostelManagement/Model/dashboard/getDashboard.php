<?php
header("Content-Type: application/json");
require_once __DIR__ . '/../config/db.php';
requireStaff();

$data = array();
$data["checks"]     = $conn->query("SELECT * FROM check_in_out ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$data["complaints"] = $conn->query("SELECT * FROM staff_complaints ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
$data["rooms"]      = $conn->query("SELECT * FROM room_inspections ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);

echo json_encode($data);
