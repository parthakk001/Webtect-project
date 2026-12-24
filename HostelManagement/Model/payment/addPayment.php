<?php
require_once __DIR__ . '/../config/db.php';
requireManager();
requirePost();

insertRow('payments', paymentFields(), 'Payment ID already exists.');
respond(true, 'Payment added successfully.');
