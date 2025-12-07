<?php
// Test file to check if sessions and functions are working
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

echo "<h1>Session & Function Test</h1>";
echo "<hr>";

echo "<h2>Session Status</h2>";
echo "Session started: " . (session_status() === PHP_SESSION_ACTIVE ? "YES" : "NO") . "<br>";
echo "Session ID: " . session_id() . "<br>";

echo "<h2>User Login Status</h2>";
echo "Is Logged In: " . (isLoggedIn() ? "YES" : "NO") . "<br>";
echo "Is Admin: " . (isAdmin() ? "YES" : "NO") . "<br>";

if (isLoggedIn()) {
    echo "User ID: " . ($_SESSION['user_id'] ?? 'Not set') . "<br>";
    echo "User Name: " . ($_SESSION['user_name'] ?? 'Not set') . "<br>";
    echo "User Email: " . ($_SESSION['user_email'] ?? 'Not set') . "<br>";
    echo "Is Admin Flag: " . ($_SESSION['is_admin'] ?? 'Not set') . "<br>";
}

echo "<h2>Configuration</h2>";
echo "Site URL: " . SITE_URL . "<br>";
echo "Database: " . DB_NAME . "<br>";

echo "<h2>Policy Files Check</h2>";
echo "Privacy Policy exists: " . (file_exists('privacy-policy.php') ? "YES" : "NO") . "<br>";
echo "Refund Policy exists: " . (file_exists('refund-policy.php') ? "YES" : "NO") . "<br>";
echo "Shipping Policy exists: " . (file_exists('shipping-policy.php') ? "YES" : "NO") . "<br>";

echo "<h2>Links to Test</h2>";
echo '<a href="privacy-policy.php">Privacy Policy</a><br>';
echo '<a href="refund-policy.php">Refund Policy</a><br>';
echo '<a href="shipping-policy.php">Shipping Policy</a><br>';
echo '<a href="login.php">Login Page</a><br>';
echo '<a href="checkout.php">Checkout (should redirect to login if not logged in)</a><br>';

echo "<hr>";
echo "<h2>Session Data</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
?>
