<?php
require __DIR__ . '/../config/db.php';
requireManager();
requirePost();

insertRow('rooms', roomFields(), 'Room ID already exists.');
respond(true, 'Room added successfully.');
