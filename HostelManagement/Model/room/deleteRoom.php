<?php
require_once __DIR__ . '/../config/db.php';
requireManager();
requirePost();

deleteRow('rooms', 'room_id', input('room_id'), 'Room');
respond(true, 'Room deleted successfully.');
