<?php
session_start();
$_SESSION['cart'] = array();
echo "Cart cleared! <a href='index.php'>Go to Home</a>";
?>
