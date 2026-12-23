<?php
<<<<<<< HEAD
$conn = new mysqli("localhost", "root", "", "hostel_emp_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
=======
// Common setup: MySQL connection + helper function. Shob Model file eta require kore.

const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'hostel_management';

// Ekhon login localStorage (auth.js) diye hoy, PHP session nai, tai false.
// PHP login banale $_SESSION['manager_id'] set kore eta true korben. Live server e false rakhben na.
const REQUIRE_LOGIN = false;

ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');

function respond($success, $message = '', $data = [])
{
    echo json_encode(['success' => $success, 'message' => $message, 'data' => $data]);
    exit;
}

set_exception_handler(function ($e) {
    error_log($e->getMessage());
    $code = $e instanceof mysqli_sql_exception ? $e->getCode() : 0;
    if ($code === 1451) respond(false, 'This record has payments. Delete the payments first.');
    if ($code === 1452) respond(false, 'Student ID does not exist.');
    respond(false, 'Server error. Please try again.');
});

session_set_cookie_params(0, '/; samesite=Lax', '', false, true);
session_start();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Database ar table na thakle nijei banay, alada kono SQL file lage na
function db()
{
    static $conn = null;
    if ($conn !== null) return $conn;

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    $conn->set_charset('utf8mb4');
    $conn->query('CREATE DATABASE IF NOT EXISTS ' . DB_NAME . ' CHARACTER SET utf8mb4');
    $conn->select_db(DB_NAME);

    $conn->query('CREATE TABLE IF NOT EXISTS students (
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
    ) ENGINE=InnoDB');

    $conn->query('CREATE TABLE IF NOT EXISTS rooms (
        room_id VARCHAR(30) PRIMARY KEY,
        room_number VARCHAR(20) NOT NULL,
        building VARCHAR(100) NOT NULL,
        floor_number INT NOT NULL,
        room_type VARCHAR(30) NOT NULL,
        room_status VARCHAR(30) NOT NULL
    ) ENGINE=InnoDB');

    $conn->query('CREATE TABLE IF NOT EXISTS payments (
        payment_id VARCHAR(30) PRIMARY KEY,
        student_id VARCHAR(30) NOT NULL,
        student_name VARCHAR(100) NOT NULL,
        fee_month VARCHAR(30) NOT NULL,
        total_fee DECIMAL(10,2) NOT NULL,
        paid_amount DECIMAL(10,2) NOT NULL,
        due_amount DECIMAL(10,2) NOT NULL,
        payment_date DATE NOT NULL,
        payment_method VARCHAR(30) NOT NULL,
        payment_status VARCHAR(30) NOT NULL,
        FOREIGN KEY (student_id) REFERENCES students(student_id)
    ) ENGINE=InnoDB');

    return $conn;
}

function requireManager()
{
    if (REQUIRE_LOGIN && !isset($_SESSION['manager_id'])) {
        http_response_code(401);
        respond(false, 'Please log in first.');
    }
}

function requirePost()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        respond(false, 'Invalid request method.');
    }
}

function input($name)
{
    $value = isset($_POST[$name]) && is_string($_POST[$name]) ? trim($_POST[$name]) : '';
    if ($value === '') respond(false, "$name is required.");
    return $value;
}

function validDate($value, $label)
{
    $d = DateTime::createFromFormat('Y-m-d', $value);
    if (!$d || $d->format('Y-m-d') !== $value) respond(false, "$label is not a valid date.");
}

function run($sql, $params = [])
{
    $stmt = db()->prepare($sql);
    if ($params) $stmt->bind_param(str_repeat('s', count($params)), ...$params);
    $stmt->execute();
    return $stmt;
}

function fetchRows($sql, $params = [])
{
    return run($sql, $params)->get_result()->fetch_all(MYSQLI_ASSOC);
}

// $table ar column name shudhu code theke ashe, user theke na
function exists($table, $column, $value)
{
    return count(fetchRows("SELECT 1 FROM $table WHERE $column = ?", [$value])) > 0;
}

function insertRow($table, $row, $duplicateMessage)
{
    $columns = implode(', ', array_keys($row));
    $marks = implode(', ', array_fill(0, count($row), '?'));
    try {
        run("INSERT INTO $table ($columns) VALUES ($marks)", array_values($row));
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1062) respond(false, $duplicateMessage);
        throw $e;
    }
}

function updateRow($table, $key, $row, $label)
{
    $id = $row[$key];
    if (!exists($table, $key, $id)) respond(false, "$label not found.");
    unset($row[$key]);
    $set = implode(' = ?, ', array_keys($row)) . ' = ?';
    $params = array_values($row);
    $params[] = $id;
    run("UPDATE $table SET $set WHERE $key = ?", $params);
}

function deleteRow($table, $key, $id, $label)
{
    if (run("DELETE FROM $table WHERE $key = ?", [$id])->affected_rows === 0) {
        respond(false, "$label not found.");
    }
}

// ---- Add ar Update er common validation ----

function studentFields()
{
    $row = ['student_id' => input('student_id'), 'full_name' => input('full_name')];
    foreach (['email', 'phone', 'gender', 'dob', 'department', 'admission_date',
              'guardian_name', 'guardian_phone', 'address'] as $f) {
        $row[$f] = isset($_POST[$f]) && is_string($_POST[$f]) ? trim($_POST[$f]) : '';
    }
    if ($row['email'] !== '' && !filter_var($row['email'], FILTER_VALIDATE_EMAIL)) respond(false, 'Email is not valid.');
    foreach (['phone', 'guardian_phone'] as $f) {
        if ($row[$f] !== '' && !preg_match('/^\+?[0-9 -]{6,19}$/', $row[$f])) respond(false, "$f is not valid.");
    }
    foreach (['dob', 'admission_date'] as $f) {
        if ($row[$f] === '') $row[$f] = null;
        else validDate($row[$f], $f);
    }
    return $row;
}

function roomFields()
{
    $row = [];
    foreach (['room_id', 'room_number', 'building', 'floor_number', 'room_type', 'room_status'] as $f) {
        $row[$f] = input($f);
    }
    if (!preg_match('/^[0-9]{1,3}$/', $row['floor_number'])) respond(false, 'Floor number is not valid.');
    return $row;
}

function paymentFields()
{
    $row = [];
    foreach (['payment_id', 'student_id', 'student_name', 'fee_month', 'total_fee',
              'paid_amount', 'payment_date', 'payment_method'] as $f) {
        $row[$f] = input($f);
    }
    foreach (['total_fee', 'paid_amount'] as $f) {
        if (!preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/', $row[$f])) respond(false, "$f is not valid.");
    }
    $total = (float)$row['total_fee'];
    $paid = (float)$row['paid_amount'];
    if ($total <= 0 || $paid > $total) respond(false, 'Please enter valid payment amounts.');
    validDate($row['payment_date'], 'Payment date');
    // due ar status server e hishab hoy
    $row['due_amount'] = number_format($total - $paid, 2, '.', '');
    $row['payment_status'] = $paid == 0 ? 'Pending' : ($paid == $total ? 'Paid' : 'Partial');
    if (!exists('students', 'student_id', $row['student_id'])) respond(false, 'Student ID does not exist.');
    return $row;
>>>>>>> 73e78df6045aa08906d0866c311d7144f6d0e7a6
}
