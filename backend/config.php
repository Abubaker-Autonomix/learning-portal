<?php
// backend/config.php

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'learning_portal_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP password is empty

// Application Configuration
define('BASE_URL', 'http://localhost/learning-portal/');
define('APP_NAME', 'Company Learning Portal');

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
?>
