<?php
require_once __DIR__ . '/../config/db.php';
requireManager();
requirePost();

updateRow('rooms', 'room_id', roomFields(), 'Room');
respond(true, 'Room updated successfully.');
