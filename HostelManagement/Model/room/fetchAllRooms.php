<?php
require_once __DIR__ . '/../config/db.php';
requireManager();

respond(true, '', fetchRows('SELECT * FROM rooms ORDER BY room_id'));
