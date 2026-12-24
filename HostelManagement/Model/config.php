<?php
// Project settings. Change these if your MySQL setup is different.
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "hostel_management_system");

define("SESSION_TIMEOUT", 900);   // seconds of inactivity before logout (15 minutes)
define("MAX_LOGIN_ATTEMPTS", 5);  // wrong passwords allowed before a short lock
define("LOCK_SECONDS", 60);       // how long the login stays locked
