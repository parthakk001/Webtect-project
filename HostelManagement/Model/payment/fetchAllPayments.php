<?php
require_once __DIR__ . '/../config/db.php';
requireManager();

respond(true, '', fetchRows('SELECT * FROM payments ORDER BY payment_id'));
