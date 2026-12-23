<?php
require_once __DIR__ . '/../config/db.php';
requireManager();
requirePost();

deleteRow('students', 'student_id', input('student_id'), 'Student');
respond(true, 'Student deleted successfully.');
