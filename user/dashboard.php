
<?php

require_once __DIR__ . '/../config/db.php';

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include __DIR__ . '/../includes/header.php';

?>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;

    background:
        linear-gradient(
            rgba(15, 25, 45, 0.30),
            rgba(15, 25, 45, 0.40)
        ),
        url('../assets/images/house-bg.jpg');

    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    background-repeat: no-repeat;
    min-height: 100vh;
}

/* Main Dashboard */

.dashboard-container {
    max-width: 1050px;
    margin: 25px auto;
    padding: 25px 20px;
    text-align: center;

    background: transparent;
    border: none;
    box-shadow: none;
}

/* Welcome Heading */

.welcome-heading {
    color: white;
    font-size: 32px;
    font-weight: bold;

    text-shadow:
        2px 2px 5px black,
        0 0 10px rgba(255,255,255,0.4);

    margin-bottom: 12px;
}

/* User Name */

.welcome-user {
    color: #64f5e5;
    font-size: 23px;

    text-shadow: 2px 2px 5px black;
}

/* Welcome Text */

.welcome-text {
    color: white;
    font-size: 16px;

    text-shadow: 2px 2px 5px black;
}

/* Section Heading */

.section-heading {
    color: white;
    font-size: 21px;
    margin-top: 25px;
    margin-bottom: 20px;

    text-shadow: 2px 2px 5px black;
}

/* Dashboard Buttons Grid */

.dashboard-links {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;

    max-width: 850px;
    margin: 20px auto;
}

/* Common Button Style */

.dashboard-links a {
    min-height: 65px;

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 12px 8px;

    color: white;
    text-decoration: none;
    text-align: center;

    font-size: 14px;
    font-weight: bold;

    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.6);

    text-shadow: 1px 1px 3px rgba(0,0,0,0.3);

    transition: all 0.3s ease;
}

/* Hover Effect */

.dashboard-links a:hover {
    transform: translateY(-5px);
    filter: brightness(1.2);

    box-shadow:
        0 0 12px rgba(255,255,255,0.7),
        0 5px 15px rgba(0,0,0,0.3);
}

/* Different Button Colours */

.dashboard-links a:nth-child(1) {
    background: linear-gradient(135deg, #ff914d, #ed7040);
}

.dashboard-links a:nth-child(2) {
    background: linear-gradient(135deg, #4895ff, #2878df);
}

.dashboard-links a:nth-child(3) {
    background: linear-gradient(135deg, #26c99a, #159b76);
}

.dashboard-links a:nth-child(4) {
    background: linear-gradient(135deg, #aa75ed, #8952c9);
}

.dashboard-links a:nth-child(5) {
    background: linear-gradient(135deg, #f276a6, #d94c83);
}

.dashboard-links a:nth-child(6) {
    background: linear-gradient(135deg, #38c9dc, #159db5);
}

.dashboard-links a:nth-child(7) {
    background: linear-gradient(135deg, #7889ed, #5265c9);
}

/* My Favorite Houses */

.dashboard-links a:nth-child(8) {
    background: linear-gradient(135deg, #20a89a, #087f70);
}
/* Change Password */
.dashboard-links a:nth-child(9) {
    background: linear-gradient(135deg, #f5a623, #e07818);
}

/* My Profile */
.dashboard-links a:nth-child(10) {
    background: linear-gradient(135deg, #5479d9, #354fa8);
}

/* Logout */
.dashboard-links a:nth-child(11) {
    background: linear-gradient(135deg, #f36d76, #d84450);
}


/* Tablet View */

@media(max-width: 700px) {

    .dashboard-links {
        grid-template-columns: repeat(2, 1fr);
    }

    .dashboard-container {
        margin: 20px 12px;
        padding: 20px 10px;
    }
}

/* Mobile View */

@media(max-width: 450px) {

    .dashboard-links {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .welcome-heading {
        font-size: 25px;
    }

    .welcome-user {
        font-size: 20px;
    }
}

</style>

<!-- User Dashboard -->

<div class="dashboard-container">

    <h2 class="welcome-heading">
        Welcome to City Rental House Finder!
    </h2>

    <h3 class="welcome-user">
        Hello,
        <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
    </h3>

    <p class="welcome-text">
        You have successfully logged in.
        Find your perfect rental house with ease!
    </p>

    <h3 class="section-heading">
        What Would You Like To Do?
    </h3>

    <div class="dashboard-links">

        <a href="../owner/add_property.php">
            Add Rental House
        </a>

        <a href="../properties/view.php">
            View Rental Houses
        </a>

        <a href="../properties/search.php">
            Search Rental Houses
        </a>

        <a href="../owner/manage.php">
            Manage My Rental Houses
        </a>

        <a href="../owner/requests.php">
            View Rental Requests
        </a>

        <a href="my_requests.php">
            My Rental Request Status
        </a>

        <a href="my_bookings.php">
            My Bookings
        </a>
<a href="favorites.php">
    My Favorite Houses
</a>

<a href="change_password.php">
    Change Password
</a>

<a href="profile.php">
    My Profile
</a>

<a href="logout.php">
    Logout
</a>

    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
