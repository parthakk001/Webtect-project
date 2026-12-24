<?php
require_once __DIR__ . '/../config/db.php';
requireManager();
requirePost();

insertRow('students', studentFields(), 'Student ID already exists.');
respond(true, 'Student added successfully.');
