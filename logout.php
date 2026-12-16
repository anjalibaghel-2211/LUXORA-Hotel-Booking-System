<?php
session_start();

// Clear only Guest session
unset($_SESSION['user_id']);
unset($_SESSION['full_name']);

// Redirect to Guest Login
header("Location: login.php");
exit();
?>