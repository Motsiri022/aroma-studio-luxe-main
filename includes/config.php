<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'aroma_studio');

// Site Configuration
define('SITE_URL', 'http://localhost/aroma-studio-luxe-main');
define('SITE_NAME', 'The Aroma Studio');
define('SITE_EMAIL', 'info@thearomastudio.co.za');
define('SITE_PHONE', '+27 82 956 6758');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error Reporting (Set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
