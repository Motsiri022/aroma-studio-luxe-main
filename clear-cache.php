<?php
/**
 * Cache Clearing Script
 * Run this file to clear all PHP caches
 */

echo "<h1>Cache Clearing Script</h1>";
echo "<hr>";

// Clear OPcache if enabled
if (function_exists('opcache_reset')) {
    opcache_reset();
    echo "<p style='color: green;'>✓ OPcache cleared successfully!</p>";
} else {
    echo "<p style='color: orange;'>⚠ OPcache not enabled or not available</p>";
}

// Clear APCu cache if enabled
if (function_exists('apcu_clear_cache')) {
    apcu_clear_cache();
    echo "<p style='color: green;'>✓ APCu cache cleared successfully!</p>";
} else {
    echo "<p style='color: orange;'>⚠ APCu not enabled or not available</p>";
}

// Clear session
session_start();
session_destroy();
echo "<p style='color: green;'>✓ Session cleared successfully!</p>";

echo "<hr>";
echo "<h2>What to do next:</h2>";
echo "<ol>";
echo "<li><strong>Close this browser tab</strong></li>";
echo "<li><strong>Clear your browser cache:</strong> Press Ctrl+Shift+Delete, select 'All time', check 'Cached images and files', click 'Clear data'</li>";
echo "<li><strong>Close your browser completely</strong></li>";
echo "<li><strong>Restart Apache in XAMPP Control Panel</strong></li>";
echo "<li><strong>Open a new browser window</strong></li>";
echo "<li><strong>Test:</strong> <a href='checkout.php'>Try accessing checkout.php</a> (you should be redirected to login)</li>";
echo "</ol>";

echo "<hr>";
echo "<h3>Verify the fix:</h3>";
echo "<p>Click this link: <a href='checkout.php' target='_blank'>Go to Checkout</a></p>";
echo "<p>If you see the checkout form, the cache is still active. If you're redirected to login, it's working!</p>";

echo "<hr>";
echo "<h3>File verification:</h3>";
echo "<p>checkout.php first 10 lines:</p>";
echo "<pre>";
echo htmlspecialchars(implode("", array_slice(file('checkout.php'), 0, 10)));
echo "</pre>";
echo "<p>If line 7 says 'requireLogin();' then the file is correct!</p>";
?>
