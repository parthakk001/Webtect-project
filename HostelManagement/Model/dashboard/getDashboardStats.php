<?php
require_once __DIR__ . '/../config/db.php';
requireManager();

$stats = fetchRows("SELECT
    (SELECT COUNT(*) FROM students) AS total_students,
    (SELECT COUNT(*) FROM rooms) AS total_rooms,
    (SELECT COUNT(*) FROM rooms WHERE room_status = 'Available') AS available_rooms,
    (SELECT COUNT(*) FROM payments WHERE due_amount > 0) AS pending_dues")[0];

respond(true, '', $stats);
