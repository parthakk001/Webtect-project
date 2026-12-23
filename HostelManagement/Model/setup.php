<?php
// Run this file ONCE in the browser: http://localhost/<your-folder>/setup.php
// It creates the database, the tables and some demo data.
require_once __DIR__ . "/config.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
$conn->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4");
$conn->select_db(DB_NAME);
$conn->set_charset("utf8mb4");

// ---------- Tables ----------
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(80) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('student','staff') NOT NULL,
    password_hash VARCHAR(255) NOT NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS rooms (
    room_id VARCHAR(20) PRIMARY KEY,
    room_number VARCHAR(10) NOT NULL,
    building VARCHAR(50) NOT NULL,
    floor_number INT NOT NULL,
    room_type VARCHAR(20) NOT NULL,
    room_status VARCHAR(20) NOT NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS payments (
    payment_id VARCHAR(20) PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL,
    fee_month VARCHAR(20) NOT NULL,
    total_fee DECIMAL(10,2) NOT NULL,
    paid_amount DECIMAL(10,2) NOT NULL,
    due_amount DECIMAL(10,2) NOT NULL,
    payment_date DATE NULL,
    payment_method VARCHAR(30) NULL,
    payment_status VARCHAR(20) NOT NULL,
    INDEX (student_id)
)");

$conn->query("CREATE TABLE IF NOT EXISTS room_assignments (
    student_id VARCHAR(20) PRIMARY KEY,
    room_id VARCHAR(20) NOT NULL,
    bed_number VARCHAR(5) NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS complaints (
    complaint_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL,
    category VARCHAR(30) NOT NULL,
    description TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pending','In Progress','Resolved') NOT NULL DEFAULT 'Pending',
    INDEX (student_id)
)");

// ---------- Demo users ----------
$users = [
    ["S1001",  "Rahim Ahmed",  "rahim@example.com",  "student", "student123"],
    ["S1002",  "Nadia Islam",  "nadia@example.com",  "student", "student123"],
    ["ST01",   "Karim Hossain", "karim@example.com", "staff",   "staff123"],
];
$stmt = $conn->prepare("INSERT IGNORE INTO users (user_id, full_name, email, role, password_hash) VALUES (?, ?, ?, ?, ?)");
foreach ($users as $u) {
    $hash = password_hash($u[4], PASSWORD_DEFAULT);
    $stmt->bind_param("sssss", $u[0], $u[1], $u[2], $u[3], $hash);
    $stmt->execute();
}

// ---------- Demo rooms ----------
$rooms = [
    ["R101", "101", "Block A", 1, "Double", "Available"],
    ["R102", "102", "Block A", 1, "Single", "Available"],
    ["R205", "205", "Block B", 2, "Triple", "Available"],
    ["R306", "306", "Block B", 3, "Shared", "Full"],
    ["R307", "307", "Block B", 3, "Double", "Maintenance"],
];
$stmt = $conn->prepare("INSERT IGNORE INTO rooms (room_id, room_number, building, floor_number, room_type, room_status) VALUES (?, ?, ?, ?, ?, ?)");
foreach ($rooms as $r) {
    $stmt->bind_param("sssiss", $r[0], $r[1], $r[2], $r[3], $r[4], $r[5]);
    $stmt->execute();
}

// ---------- Demo payments (for S1001) ----------
$payments = [
    ["P001", "S1001", "2026-10", 6000, 6000, 0,    "2026-10-05", "Cash",           "Paid"],
    ["P002", "S1001", "2026-11", 6000, 3000, 3000, "2026-11-07", "Bank Transfer",  "Partial"],
    ["P003", "S1001", "2026-12", 6000, 0,    6000, null,         null,             "Pending"],
];
$stmt = $conn->prepare("INSERT IGNORE INTO payments (payment_id, student_id, fee_month, total_fee, paid_amount, due_amount, payment_date, payment_method, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
foreach ($payments as $p) {
    $stmt->bind_param("sssdddsss", $p[0], $p[1], $p[2], $p[3], $p[4], $p[5], $p[6], $p[7], $p[8]);
    $stmt->execute();
}

echo "<h2>Setup complete</h2>";
echo "<p>Database <b>" . htmlspecialchars(DB_NAME) . "</b> is ready.</p>";
echo "<ul>";
echo "<li>Student: <b>S1001</b> / <b>student123</b> (has demo payments)</li>";
echo "<li>Student: <b>S1002</b> / <b>student123</b></li>";
echo "<li>Staff: <b>ST01</b> / <b>staff123</b></li>";
echo "</ul>";
echo "<p><a href='login.php?role=student'>Student login</a> | <a href='login.php?role=staff'>Staff login</a></p>";
echo "<p style='color:#b91c1c'>For safety, delete setup.php after you have run it.</p>";
