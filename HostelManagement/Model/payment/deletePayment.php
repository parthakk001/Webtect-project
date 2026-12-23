<?php
require_once __DIR__ . '/../config/db.php';
requireManager();
requirePost();

deleteRow('payments', 'payment_id', input('payment_id'), 'Payment');
respond(true, 'Payment deleted successfully.');
