<?php
// Run only once: creates the database and tables
$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS hostel_emp_db");
$conn->select_db("hostel_emp_db");

$conn->query("CREATE TABLE IF NOT EXISTS check_in_out (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(50) NOT NULL,
    student_id VARCHAR(10) NOT NULL,
    room_no VARCHAR(4) NOT NULL,
    check_in VARCHAR(5) NOT NULL,
    check_out VARCHAR(5) NOT NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS complaints (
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

echo "Setup complete.<br>";
echo "<a href='../../View/staff/staffDashboard.html'>Go to dashboard</a>";
