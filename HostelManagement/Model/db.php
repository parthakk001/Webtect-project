<?php
require_once __DIR__ . "/config.php";

// Make MySQL errors throw exceptions so we can handle them in one place
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    die("Database connection failed. Did you run setup.php first?");
}
