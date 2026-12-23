<?php
// Run this file ONCE in the browser: http://localhost/<your-folder>/Model/setup.php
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
    role ENUM('student','staff','manager','accountant') NOT NULL,
    password_hash VARCHAR(255) NOT NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS students (
    student_id VARCHAR(30) PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150),
    phone VARCHAR(20),
    gender VARCHAR(20),
    dob DATE NULL,
    department VARCHAR(100),
    admission_date DATE NULL,
    guardian_name VARCHAR(100),
    guardian_phone VARCHAR(20),
    address VARCHAR(255)
) ENGINE=InnoDB");

$conn->query("CREATE TABLE IF NOT EXISTS rooms (
    room_id VARCHAR(30) PRIMARY KEY,
    room_number VARCHAR(20) NOT NULL,
    building VARCHAR(100) NOT NULL,
    floor_number INT NOT NULL,
    room_type VARCHAR(30) NOT NULL,
    room_status VARCHAR(30) NOT NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS payments (
    payment_id VARCHAR(30) PRIMARY KEY,
    student_id VARCHAR(30) NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    fee_month VARCHAR(30) NOT NULL,
    total_fee DECIMAL(10,2) NOT NULL,
    paid_amount DECIMAL(10,2) NOT NULL,
    due_amount DECIMAL(10,2) NOT NULL,
    payment_date DATE NULL,
    payment_method VARCHAR(30) NULL,
    payment_status VARCHAR(30) NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id)
) ENGINE=InnoDB");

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

// Staff module
$conn->query("CREATE TABLE IF NOT EXISTS check_in_out (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(50) NOT NULL,
    student_id VARCHAR(10) NOT NULL,
    room_no VARCHAR(4) NOT NULL,
    check_in VARCHAR(5) NOT NULL,
    check_out VARCHAR(5) NOT NULL
)");
$conn->query("CREATE TABLE IF NOT EXISTS staff_complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id VARCHAR(10) NOT NULL,
    room_no VARCHAR(4) NOT NULL,
    complaint TEXT NOT NULL
)");
$conn->query("CREATE TABLE IF NOT EXISTS room_inspections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id VARCHAR(10) NOT NULL,
    room_no VARCHAR(4) NOT NULL,
    start_time VARCHAR(5) NOT NULL,
    end_time VARCHAR(5) NOT NULL
)");

// Accountant module
$conn->query("CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(30) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    expense_date DATE NOT NULL,
    description VARCHAR(200)
)");
$conn->query("CREATE TABLE IF NOT EXISTS fee_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(50) NOT NULL,
    student_id VARCHAR(30) NOT NULL,
    room VARCHAR(10),
    fee_month VARCHAR(7) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    method VARCHAR(30) NOT NULL,
    pay_date DATE NOT NULL
)");

// ---------- Demo users ----------
$users = [
    ["22-12345-1", "Rahim Ahmed",  "rahim@example.com",  "student", "student123"],
    ["22-12346-1", "Nadia Islam",  "nadia@example.com",  "student", "student123"],
    ["ST01",   "Karim Hossain", "karim@example.com", "staff",   "staff123"],
    ["MG01",   "Hostel Manager",    "manager@example.com",    "manager",    "manager123"],
    ["AC01",   "Hostel Accountant", "accountant@example.com", "accountant", "account123"],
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

$conn->query("INSERT IGNORE INTO students (student_id, full_name, email) VALUES
    ('22-12345-1', 'Rahim Ahmed', 'rahim@example.com'),
    ('22-12346-1', 'Nadia Islam', 'nadia@example.com')");

// ---------- Demo payments (for 22-12345-1) ----------
$payments = [
    ["P001", "22-12345-1", "2026-10", 6000, 6000, 0,    "2026-10-05", "Cash",           "Paid"],
    ["P002", "22-12345-1", "2026-11", 6000, 3000, 3000, "2026-11-07", "Bank Transfer",  "Partial"],
    ["P003", "22-12345-1", "2026-12", 6000, 0,    6000, null,         null,             "Pending"],
];
$stmt = $conn->prepare("INSERT IGNORE INTO payments (payment_id, student_id, student_name, fee_month, total_fee, paid_amount, due_amount, payment_date, payment_method, payment_status) VALUES (?, ?, 'Rahim Ahmed', ?, ?, ?, ?, ?, ?, ?)");
foreach ($payments as $p) {
    $stmt->bind_param("sssdddsss", $p[0], $p[1], $p[2], $p[3], $p[4], $p[5], $p[6], $p[7], $p[8]);
    $stmt->execute();
}

echo "<h2>Setup complete</h2>";
echo "<p>Database <b>" . htmlspecialchars(DB_NAME) . "</b> is ready.</p>";
echo "<ul>";
echo "<li>Manager: <b>MG01</b> / <b>manager123</b></li>";
echo "<li>Accountant: <b>AC01</b> / <b>account123</b></li>";
echo "<li>Staff: <b>ST01</b> / <b>staff123</b></li>";
echo "<li>Student: <b>22-12345-1</b> or <b>22-12346-1</b> / <b>student123</b></li>";
echo "</ul>";
echo "<p><a href='../View/first.html'>Go to login</a></p>";
echo "<p style='color:#b91c1c'>For safety, delete setup.php after you have run it.</p>";
