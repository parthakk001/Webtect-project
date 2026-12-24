<?php
// Common setup for the JSON model files (manager, staff, accountant).
// Connection comes from Model/db.php, login/session from Model/auth.php.
require_once __DIR__ . '/../auth.php';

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

require_once __DIR__ . '/../db.php';

function db()
{
    global $conn;
    return $conn;
}

function requireManager()
{
    if (!has_role('manager')) {
        http_response_code(401);
        respond(false, 'Please log in first.');
    }
}

function requireStaff()
{
    if (!has_role('staff')) json_out(['error' => 'Please log in as staff.'], 401);
}

function requireAccountant()
{
    if (!has_role('accountant')) json_out(['login' => false], 401);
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
}
