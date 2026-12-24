<?php
require_once __DIR__ . '/../config/db.php';
requireManager();
requirePost();

updateRow('payments', 'payment_id', paymentFields(), 'Payment');
respond(true, 'Payment updated successfully.');
