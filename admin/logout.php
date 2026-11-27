
<?php
require_once __DIR__ . '/../config/db.php';

// Clear admin session
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);

// Redirect to admin login page
header("Location: login.php");
exit();
?>
