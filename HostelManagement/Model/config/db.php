<?php
$conn = new mysqli("localhost", "root", "", "hostel_emp_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
