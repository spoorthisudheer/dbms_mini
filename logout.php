<?php
// logout.php
session_start();

// Unset all of the session variables for customer
unset($_SESSION['customer_id']);
unset($_SESSION['customer_name']);

// Redirect to login page
header("Location: login.php");
exit;
?>
