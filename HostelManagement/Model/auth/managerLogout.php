<?php
require_once __DIR__ . '/../config/db.php';
requirePost();
$_SESSION = [];
session_destroy();
respond(true, 'Logged out.');
