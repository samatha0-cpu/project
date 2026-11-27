
<?php

require_once __DIR__ . '/../config/db.php';

// Clear session data
$_SESSION = array();

// Destroy session
session_destroy();

// Return to home page
header("Location: ../index.php");
exit();

?>
