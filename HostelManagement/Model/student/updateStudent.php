<?php
require_once __DIR__ . '/../config/db.php';
requireManager();
requirePost();

updateRow('students', 'student_id', studentFields(), 'Student');
respond(true, 'Student updated successfully.');
