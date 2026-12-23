<?php
require_once __DIR__ . '/../config/db.php';
requireManager();

respond(true, '', fetchRows('SELECT * FROM students ORDER BY student_id'));
