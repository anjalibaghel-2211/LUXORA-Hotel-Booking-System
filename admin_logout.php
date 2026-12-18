```php
<?php
session_start();

// Clear only Admin session
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_email']);
unset($_SESSION['admin_logged_in']);

// Redirect to Admin Login
header("Location: admin_login.php");
exit();
?>
```