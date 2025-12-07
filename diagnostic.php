<?php
/**
 * DIAGNOSTIC SCRIPT
 * Please run this and copy ALL the output to share with me
 */

echo "========================================\n";
echo "DIAGNOSTIC INFORMATION\n";
echo "========================================\n\n";

// 1. PHP Info
echo "1. PHP VERSION: " . phpversion() . "\n\n";

// 2. Current file location
echo "2. THIS FILE IS AT: " . __FILE__ . "\n\n";

// 3. Document root
echo "3. DOCUMENT ROOT: " . $_SERVER['DOCUMENT_ROOT'] . "\n\n";

// 4. Current working directory
echo "4. CURRENT DIRECTORY: " . getcwd() . "\n\n";

// 5. Check if files exist
echo "5. FILE EXISTENCE CHECK:\n";
$files_to_check = [
    'checkout.php',
    'privacy-policy.php',
    'refund-policy.php',
    'shipping-policy.php',
    'admin/dashboard.php',
    'admin/products.php',
    'admin/orders.php',
    'admin/header.php',
    'includes/config.php',
    'includes/functions.php'
];

foreach ($files_to_check as $file) {
    $exists = file_exists($file) ? '✓ EXISTS' : '✗ NOT FOUND';
    echo "   $file: $exists\n";
}

echo "\n6. ADMIN DIRECTORY CONTENTS:\n";
if (is_dir('admin')) {
    $admin_files = scandir('admin');
    foreach ($admin_files as $file) {
        if ($file != '.' && $file != '..') {
            echo "   - $file\n";
        }
    }
} else {
    echo "   ✗ admin directory does NOT exist!\n";
}

echo "\n7. CHECKOUT.PHP FIRST 15 LINES:\n";
if (file_exists('checkout.php')) {
    $lines = file('checkout.php');
    for ($i = 0; $i < min(15, count($lines)); $i++) {
        echo "   " . ($i + 1) . ": " . htmlspecialchars($lines[$i]);
    }
} else {
    echo "   ✗ checkout.php not found!\n";
}

echo "\n8. SESSION CHECK:\n";
session_start();
echo "   Session status: " . (session_status() === PHP_SESSION_ACTIVE ? 'ACTIVE' : 'INACTIVE') . "\n";
echo "   Session ID: " . session_id() . "\n";
echo "   Logged in: " . (isset($_SESSION['user_id']) ? 'YES (User ID: ' . $_SESSION['user_id'] . ')' : 'NO') . "\n";

echo "\n9. FUNCTIONS CHECK:\n";
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
echo "   isLoggedIn() function: " . (function_exists('isLoggedIn') ? '✓ EXISTS' : '✗ NOT FOUND') . "\n";
echo "   requireLogin() function: " . (function_exists('requireLogin') ? '✓ EXISTS' : '✗ NOT FOUND') . "\n";
echo "   isAdmin() function: " . (function_exists('isAdmin') ? '✓ EXISTS' : '✗ NOT FOUND') . "\n";

echo "\n10. OPCACHE STATUS:\n";
if (function_exists('opcache_get_status')) {
    $status = opcache_get_status();
    echo "   OPcache enabled: " . ($status['opcache_enabled'] ? 'YES' : 'NO') . "\n";
    if ($status['opcache_enabled']) {
        echo "   Cached scripts: " . $status['opcache_statistics']['num_cached_scripts'] . "\n";
        echo "   Cache full: " . ($status['cache_full'] ? 'YES - THIS IS THE PROBLEM!' : 'NO') . "\n";
    }
} else {
    echo "   OPcache: Not available\n";
}

echo "\n========================================\n";
echo "COPY ALL THE OUTPUT ABOVE AND SHARE IT\n";
echo "========================================\n";
?>
