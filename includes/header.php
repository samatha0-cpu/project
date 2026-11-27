
<?php
require_once __DIR__ . '/../config/db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>City Rental House Finder</title>

    <link rel="stylesheet"
          href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>

<body>

<header>
    <div class="navbar">

        <h2>City Rental House  Finder</h2>

        <nav>
            <a href="<?php echo BASE_URL; ?>/index.php">
                Home
            </a>

            <?php if (isset($_SESSION['user_id'])) { ?>

                <a href="<?php echo BASE_URL; ?>/user/dashboard.php">
                    Dashboard
                </a>

                <a href="<?php echo BASE_URL; ?>/user/logout.php">
                    Logout
                </a>

            <?php } else { ?>

                <a href="<?php echo BASE_URL; ?>/user/login.php">
                    Login
                </a>

                <a href="<?php echo BASE_URL; ?>/user/register.php">
                    Register
                </a>
                <a href="<?php echo BASE_URL; ?>/admin/login.php">Admin</a>

            <?php } ?>

        </nav>

    </div>
</header>
