
<?php

require_once __DIR__ . '/../config/db.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$adminName = $_SESSION['admin_name'] ?? 'Admin';

// Dashboard statistics
$totalUsers = $conn->query(
    "SELECT COUNT(*) AS total FROM users WHERE role = 'user'"
)->fetch_assoc()['total'];

$totalProperties = $conn->query(
    "SELECT COUNT(*) AS total FROM properties"
)->fetch_assoc()['total'];

$availableProperties = $conn->query(
    "SELECT COUNT(*) AS total FROM properties WHERE status = 'Available'"
)->fetch_assoc()['total'];

$rentedProperties = $conn->query(
    "SELECT COUNT(*) AS total FROM properties WHERE status = 'Rented'"
)->fetch_assoc()['total'];

$totalBookings = $conn->query(
    "SELECT COUNT(*) AS total FROM bookings"
)->fetch_assoc()['total'];

$confirmedBookings = $conn->query(
    "SELECT COUNT(*) AS total FROM bookings WHERE booking_status = 'Confirmed'"
)->fetch_assoc()['total'];

$cancelledBookings = $conn->query(
    "SELECT COUNT(*) AS total FROM bookings WHERE booking_status = 'Cancelled'"
)->fetch_assoc()['total'];

// Latest registered users
$latestUsers = $conn->query("
    SELECT id, name, email
    FROM users
    WHERE role = 'user'
    ORDER BY id DESC
    LIMIT 3
");

// Latest properties
$latestProperties = $conn->query("
    SELECT id, house_name, city, rent, status
    FROM properties
    ORDER BY id DESC
    LIMIT 3
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | City Rental House Finder</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f3f6fa;
    color: #24364b;
    overflow-x: hidden;
}

/* SIDEBAR */

.sidebar {
    width: 245px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #172f4d;
    color: white;
    padding: 22px 14px;
    z-index: 100;
}

.logo {
    padding: 8px 10px 25px;
    border-bottom: 1px solid #38516b;
}

.logo h2 {
    font-size: 20px;
    line-height: 1.4;
}

.sidebar-menu {
    margin-top: 25px;
}

.sidebar-menu a {
    display: block;
    color: #dce5ef;
    text-decoration: none;
    padding: 14px 16px;
    margin-bottom: 8px;
    border-radius: 7px;
    font-size: 14px;
    transition: 0.2s;
}

.sidebar-menu a:hover,
.sidebar-menu a.active {
    background: #176fd1;
    color: white;
}

/* TOP NAVIGATION */

.topbar {
    width: calc(100% - 245px);
    height: 65px;
    margin-left: 245px;
    background: #172f4d;
    color: white;

    display: flex;
    justify-content: space-between;
    align-items: center;

    padding: 0 28px;
}

.topbar h2 {
    font-size: 19px;
}

.topbar-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.admin-welcome {
    color: white;
    font-size: 13px;
    white-space: nowrap;
}

.logout-btn {
    display: inline-block;
    background: #e74c3c;
    color: white !important;
    text-decoration: none !important;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: bold;
    white-space: nowrap;
    transition: 0.3s;
}

.logout-btn:hover {
    background: #c0392b;
}

/* MAIN CONTENT */

.main {
    margin-left: 245px;
    padding: 25px;
}

/* WELCOME BANNER */

.welcome-banner {
    background:
        linear-gradient(
            100deg,
            rgba(20,57,95,0.91),
            rgba(12,145,160,0.88)
        ),
        url('../assets/images/house-bg.jpg');

    background-size: cover;
    background-position: center;

    min-height: 120px;
    border-radius: 12px;
    padding: 28px;

    display: flex;
    align-items: center;

    color: white;
    margin-bottom: 28px;
}

.welcome-banner h1 {
    font-size: 26px;
    margin-bottom: 9px;
}

.welcome-banner p {
    font-size: 14px;
    line-height: 1.5;
}

/* SECTION HEADINGS */

.section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.section-title h2,
.management-title {
    font-size: 20px;
    color: #19395f;
}

.section-title span {
    font-size: 11px;
    color: #75869a;
    letter-spacing: 1px;
}

/* STATISTICS */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 13px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 10px;
    padding: 17px;
    min-height: 88px;
    border-left: 4px solid #1769d2;
    box-shadow: 0 2px 9px rgba(0,0,0,0.05);
    transition: 0.2s;
}

.stat-card:hover {
    transform: translateY(-3px);
}

.stat-card h2 {
    font-size: 25px;
    color: #19395f;
    margin-bottom: 7px;
}

.stat-card p {
    font-size: 12px;
    color: #718096;
}

.stat-card:nth-child(2) {
    border-left-color: #1598aa;
}

.stat-card:nth-child(3) {
    border-left-color: #20a66a;
}

.stat-card:nth-child(4) {
    border-left-color: #ed982e;
}

.stat-card:nth-child(5) {
    border-left-color: #9255d5;
}

.stat-card:nth-child(6) {
    border-left-color: #138fbd;
}

.stat-card:nth-child(7) {
    border-left-color: #e34d59;
}

/* MANAGEMENT */

.management-title {
    margin-bottom: 15px;
}

.management-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 30px;
}

.management-card {
    background: white;
    padding: 23px 20px;
    border-radius: 10px;
    border-top: 4px solid #19395f;
    box-shadow: 0 3px 10px rgba(0,0,0,0.06);
    transition: 0.2s;
}

.management-card:hover {
    transform: translateY(-3px);
}

.management-card:nth-child(2) {
    border-top-color: #1598aa;
}

.management-card:nth-child(3) {
    border-top-color: #20a66a;
}

.management-card h3 {
    font-size: 17px;
    margin-bottom: 11px;
    color: #19395f;
}

.management-card p {
    color: #718096;
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 18px;
}

.management-card a {
    display: inline-block;
    text-decoration: none;
    background: #19395f;
    color: white;
    padding: 10px 17px;
    border-radius: 6px;
    font-size: 12px;
}

.management-card:nth-child(2) a {
    background: #1598aa;
}

.management-card:nth-child(3) a {
    background: #159b69;
}

/* QUICK LINKS */

.quick-section {
    background: #e8f1fb;
    border: 1px solid #d1e1f3;
    border-radius: 12px;
    padding: 18px;
    margin-bottom: 25px;
}

.quick-section h2 {
    color: #19395f;
    font-size: 19px;
    margin-bottom: 16px;
}

.quick-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.quick-card {
    background: white;
    border-radius: 9px;
    overflow: hidden;
    border: 1px solid #e0e7ef;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.preview-header {
    padding: 14px;
    font-weight: bold;
    font-size: 14px;
    background: #f7f9fc;
    border-bottom: 1px solid #e5eaf0;
}

.preview-content {
    padding: 15px;
    min-height: 180px;
}

.preview-content h3 {
    font-size: 16px;
    margin-bottom: 10px;
}

.preview-content p {
    font-size: 12px;
    color: #758397;
    line-height: 1.5;
    margin-bottom: 12px;
}

/* PREVIEW TABLE */

.preview-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 11px;
}

.preview-table th {
    background: #edf2f8;
    padding: 9px 6px;
    text-align: left;
    color: #344b63;
}

.preview-table td {
    padding: 10px 6px;
    border-bottom: 1px solid #e8edf3;
    color: #4a5c70;
    overflow-wrap: anywhere;
}

.status {
    display: inline-block;
    padding: 4px 7px;
    border-radius: 4px;
    font-size: 10px;
    background: #d9f4e4;
    color: #16814a;
}

.status.rented {
    background: #fff0d9;
    color: #a56a12;
}

.preview-link {
    display: inline-block;
    margin-top: 13px;
    padding: 9px 14px;
    background: #19395f;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 12px;
}

.quick-card:nth-child(2) .preview-link {
    background: #1598aa;
}

.quick-card:nth-child(3) .preview-link {
    background: #209568;
}

.preview-label {
    text-align: center;
    padding: 12px;
    font-size: 13px;
    font-weight: bold;
    color: #19395f;
    border-top: 1px solid #edf0f4;
}

/* FOOTER */

.footer {
    margin-left: 245px;
    text-align: center;
    padding: 20px;
    color: #8492a3;
    font-size: 12px;
}

/* TABLET */

@media(max-width: 1050px) {

    .stats-grid {
        grid-template-columns: repeat(3, 1fr);
    }

    .management-grid,
    .quick-grid {
        grid-template-columns: repeat(2, 1fr);
    }

}

/* MOBILE */

@media(max-width: 700px) {

    .sidebar {
        width: 70px;
        padding: 15px 7px;
    }

    .logo h2,
    .sidebar-menu a span {
        display: none;
    }

    .logo {
        padding: 8px 0 20px;
    }

    .sidebar-menu a {
        text-align: center;
        padding: 15px 5px;
        font-size: 12px;
    }

    .topbar {
        width: calc(100% - 70px);
        margin-left: 70px;
        padding: 0 12px;
    }

    .topbar h2 {
        font-size: 15px;
    }

    .topbar-right {
        gap: 8px;
    }

    .admin-welcome {
        font-size: 10px;
    }

    .logout-btn {
        padding: 8px 10px;
        font-size: 11px;
    }

    .main {
        margin-left: 70px;
        padding: 14px;
    }

    .footer {
        margin-left: 70px;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .management-grid,
    .quick-grid {
        grid-template-columns: 1fr;
    }

}

@media(max-width: 400px) {

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .welcome-banner h1 {
        font-size: 21px;
    }

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        <h2>City Rental<br>House Finder</h2>
    </div>

    <div class="sidebar-menu">

        <a href="dashboard.php" class="active">
            Dashboard
        </a>

        <a href="../index.php">
            Home Page
        </a>

        <a href="users.php">
            Users
        </a>

        <a href="properties.php">
            Properties
        </a>

        <a href="manage_bookings.php">
            Bookings
        </a>

    </div>

</div>


<!-- TOP NAVIGATION -->

<div class="topbar">

    <h2>Admin Dashboard</h2>

    <div class="topbar-right">

        <div class="admin-welcome">
            Welcome, <?php echo htmlspecialchars($adminName); ?>
        </div>

        <a href="logout.php" class="logout-btn">
            Logout
        </a>

    </div>

</div>


<!-- MAIN CONTENT -->

<div class="main">

    <!-- WELCOME BANNER -->

    <div class="welcome-banner">

        <div>

            <h1>
                Welcome, <?php echo htmlspecialchars($adminName); ?>!
            </h1>

            <p>
                Manage users, rental properties and bookings
                from your admin dashboard.
            </p>

        </div>

    </div>


    <!-- DASHBOARD OVERVIEW -->

    <div class="section-title">

        <h2>Dashboard Overview</h2>

        <span>PROJECT STATISTICS</span>

    </div>


    <div class="stats-grid">

        <div class="stat-card">
            <h2><?php echo $totalUsers; ?></h2>
            <p>Registered Users</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $totalProperties; ?></h2>
            <p>Total Properties</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $availableProperties; ?></h2>
            <p>Available Properties</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $rentedProperties; ?></h2>
            <p>Rented Properties</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $totalBookings; ?></h2>
            <p>Total Bookings</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $confirmedBookings; ?></h2>
            <p>Confirmed Bookings</p>
        </div>

        <div class="stat-card">
            <h2><?php echo $cancelledBookings; ?></h2>
            <p>Cancelled Bookings</p>
        </div>

    </div>


    <!-- MANAGEMENT -->

    <h2 class="management-title">Management</h2>

    <div class="management-grid">

        <div class="management-card">

            <h3>Manage Users</h3>

            <p>
                View and manage all registered users
                in your application.
            </p>

            <a href="users.php">View Users</a>

        </div>


        <div class="management-card">

            <h3>Manage Properties</h3>

            <p>
                View, edit and delete rental properties.
            </p>

            <a href="properties.php">View Properties</a>

        </div>


        <div class="management-card">

            <h3>Manage Bookings</h3>

            <p>
                View booking details and update booking status.
            </p>

            <a href="manage_bookings.php">View Bookings</a>

        </div>

    </div>


    <!-- QUICK LINKS -->

    <div class="quick-section">

        <h2>Quick Links</h2>

        <div class="quick-grid">


            <!-- HOME PAGE -->

            <div class="quick-card">

                <div class="preview-header">
                    City Rental House Finder
                </div>

                <div class="preview-content">

                    <h3>Find Your Perfect Rental House</h3>

                    <p>
                        Explore available rental houses
                        and find a suitable property in your city.
                    </p>

                    <a href="../index.php" class="preview-link">
                        Open Home Page
                    </a>

                </div>

                <div class="preview-label">
                    Home Page
                </div>

            </div>


            <!-- USERS PAGE -->

            <div class="quick-card">

                <div class="preview-header">
                    Registered Users
                </div>

                <div class="preview-content">

                    <h3>Latest Users</h3>

                    <table class="preview-table">

                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                        </tr>

                        <?php if ($latestUsers && $latestUsers->num_rows > 0): ?>

                            <?php while ($user = $latestUsers->fetch_assoc()): ?>

                                <tr>
                                    <td><?php echo (int)$user['id']; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($user['name']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user['email']); ?>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="3">No users found</td>
                            </tr>

                        <?php endif; ?>

                    </table>

                    <a href="users.php" class="preview-link">
                        View All Users
                    </a>

                </div>

                <div class="preview-label">
                    Users Page
                </div>

            </div>


            <!-- PROPERTIES PAGE -->

            <div class="quick-card">

                <div class="preview-header">
                    Rental Properties
                </div>

                <div class="preview-content">

                    <h3>Latest Properties</h3>

                    <table class="preview-table">

                        <tr>
                            <th>House</th>
                            <th>City</th>
                            <th>Status</th>
                        </tr>

                        <?php if ($latestProperties && $latestProperties->num_rows > 0): ?>

                            <?php while ($property = $latestProperties->fetch_assoc()): ?>

                                <tr>

                                    <td>
                                        <?php echo htmlspecialchars($property['house_name']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($property['city']); ?>
                                    </td>

                                    <td>

                                        <?php if ($property['status'] == 'Available'): ?>

                                            <span class="status">Available</span>

                                        <?php else: ?>

                                            <span class="status rented">Rented</span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="3">No properties found</td>
                            </tr>

                        <?php endif; ?>

                    </table>

                    <a href="properties.php" class="preview-link">
                        View All Properties
                    </a>

                </div>

                <div class="preview-label">
                    Properties Page
                </div>

            </div>

        </div>

    </div>

</div>


<!-- FOOTER -->

<div class="footer">

    City Rental House Finder | Admin Dashboard

</div>

</body>
</html>
